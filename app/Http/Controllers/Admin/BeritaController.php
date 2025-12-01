<?php

namespace App\Http\Controllers\Admin;

use App\Models\Berita;
use App\Models\Lembaga;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Berita::with(['lembaga', 'author']);
        
        // Filter berdasarkan role user menggunakan collection method
        $userRoles = $user->activeRoles;
        $hasAdminLembagaRole = $userRoles->where('role_name', 'admin_lembaga')->isNotEmpty();
        $hasSuperAdminRole = $userRoles->where('role_name', 'admin')->isNotEmpty();
        $hasYayasanRole = $userRoles->where('role_name', 'admin_yayasan')->isNotEmpty();
        
        if ($hasAdminLembagaRole && !$hasSuperAdminRole) {
            // Admin lembaga hanya bisa lihat berita lembaga mereka
            $lembagaId = $userRoles->where('role_name', 'admin_lembaga')->first()?->lembaga_id;
            $query->where('lembaga_id', $lembagaId);
        } elseif ($hasSuperAdminRole || $hasYayasanRole) {
            // Superadmin dan admin yayasan bisa lihat semua
            if ($request->has('lembaga_id') && $request->lembaga_id != '') {
                if ($request->lembaga_id == 'yayasan') {
                    $query->whereNull('lembaga_id');
                } else {
                    $query->where('lembaga_id', $request->lembaga_id);
                }
            }
        }
        
        // Filter berdasarkan status - using correct column name
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'published') {
                $query->where('is_published', true);
            } elseif ($request->status == 'draft') {
                $query->where('is_published', false);
            }
        }
        
        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('konten', 'like', '%' . $search . '%');
            });
        }
        
        // Filter featured - DISABLED: is_featured column does not exist in beritas table
        // if ($request->has('is_featured') && $request->is_featured != '') {
        //     $query->where('is_featured', $request->is_featured == '1');
        // }
        
        $beritas = $query->orderBy('created_at', 'desc')->paginate(10);
        $lembagas = Lembaga::active()->get();
        
        return view('admin.berita.index', compact('beritas', 'lembagas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lembagas = Lembaga::active()->get();
        return view('admin.berita.create', compact('lembagas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBeritaRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        // Process tags
        if (!empty($validated['tags'])) {
            if (is_string($validated['tags'])) {
                $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
            }
        } else {
            $validated['tags'] = null;
        }

        // Auto-generate excerpt if empty
        if (empty($validated['excerpt'])) {
            $validated['excerpt'] = Str::limit(strip_tags($validated['konten']), 200);
        }

        $validated['slug'] = Str::slug($validated['judul']);
        $validated['author_id'] = Auth::id();
        
        if ($validated['status'] == 'published' && !isset($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        Berita::create($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Berita $berita)
    {
        return view('admin.berita.show', compact('berita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Berita $berita)
    {
        $lembagas = Lembaga::active()->get();
        return view('admin.berita.edit', compact('berita', 'lembagas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBeritaRequest $request, Berita $berita)
    {
        $validated = $request->validated();

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        // Process tags
        if (!empty($validated['tags'])) {
            if (is_string($validated['tags'])) {
                $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
            }
        } else {
            $validated['tags'] = null;
        }

        // Auto-generate excerpt if empty
        if (empty($validated['excerpt'])) {
            $validated['excerpt'] = Str::limit(strip_tags($validated['konten']), 200);
        }

        $validated['slug'] = Str::slug($validated['judul']);
        
        if ($validated['status'] == 'published' && !isset($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berita $berita)
    {
        try {
            Log::info('Delete request received for berita ID: ' . $berita->id);
            
            // Store berita title for success message
            $beritaTitle = $berita->judul;
            
            // Delete image if exists
            if ($berita->gambar) {
                if (Storage::disk('public')->exists($berita->gambar)) {
                    Storage::disk('public')->delete($berita->gambar);
                    Log::info('Deleted image: ' . $berita->gambar);
                } else {
                    Log::warning('Image not found: ' . $berita->gambar);
                }
            }
            
            // Delete the berita
            $berita->delete();
            Log::info('Berita deleted successfully: ' . $beritaTitle);

            // Return with success message
            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita "' . $beritaTitle . '" berhasil dihapus!')
                ->with('alert', 'success');
                
        } catch (\Exception $e) {
            Log::error('Error deleting berita ID ' . $berita->id . ': ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('admin.berita.index')
                ->with('error', 'Terjadi kesalahan saat menghapus berita: ' . $e->getMessage())
                ->with('alert', 'error');
        }
    }
}
