<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Berita;
use App\Models\Lembaga;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::where('is_published', true)
                      ->where('tanggal_publish', '<=', now())
                      ->with(['lembaga', 'author']);
        
        // Filter by lembaga
        if ($request->has('lembaga') && $request->lembaga != '') {
            if ($request->lembaga == 'yayasan') {
                $query->whereNull('lembaga_id');
            } else {
                $query->where('lembaga_id', $request->lembaga);
            }
        }
        
        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }
        
        $beritas = $query->orderBy('tanggal_publish', 'desc')->paginate(12);
        
        // Get featured news
        $featuredBerita = Berita::where('is_published', true)
            ->where('tanggal_publish', '<=', now())
            ->with(['lembaga', 'author'])
            ->orderBy('tanggal_publish', 'desc')
            ->take(3)
            ->get();
        
        // Get lembagas for filter
        $lembagas = Lembaga::all();
        
        return view('berita.index', compact('beritas', 'featuredBerita', 'lembagas'));
    }
    
    public function show($slug)
    {
        $berita = Berita::where('is_published', true)
                       ->where('tanggal_publish', '<=', now())
                       ->where('slug', $slug)
                       ->with(['lembaga', 'author'])
                       ->firstOrFail();
        
        // Get related news
        $relatedBerita = Berita::where('is_published', true)
            ->where('tanggal_publish', '<=', now())
            ->where('id', '!=', $berita->id)
            ->where(function($query) use ($berita) {
                if ($berita->lembaga_id) {
                    $query->where('lembaga_id', $berita->lembaga_id)
                          ->orWhere('kategori', $berita->kategori);
                } else {
                    $query->where('kategori', $berita->kategori)
                          ->orWhereNull('lembaga_id');
                }
            })
            ->with(['lembaga', 'author'])
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();
        
        return view('berita.show', compact('berita', 'relatedBerita'));
    }
    
    public function kategori($kategori)
    {
        $beritas = Berita::where('is_published', true)
                        ->where('tanggal_publish', '<=', now())
                        ->where('kategori', $kategori)
                        ->with(['lembaga', 'author'])
                        ->orderBy('tanggal_publish', 'desc')
                        ->paginate(12);
        
        $kategoriNames = [
            'umum' => 'Berita Umum',
            'akademik' => 'Berita Akademik',
            'prestasi' => 'Prestasi',
            'kegiatan' => 'Kegiatan',
            'pengumuman' => 'Pengumuman'
        ];
        
        $kategoriName = $kategoriNames[$kategori] ?? 'Berita';
        
        return view('berita.kategori', compact('beritas', 'kategori', 'kategoriName'));
    }
    
    public function lembaga($id)
    {
        if ($id == 'yayasan') {
            $lembaga = null;
            $lembagaName = 'Yayasan';
            $beritas = Berita::where('is_published', true)
                            ->where('tanggal_publish', '<=', now())
                            ->whereNull('lembaga_id')
                            ->with(['lembaga', 'author'])
                            ->orderBy('tanggal_publish', 'desc')
                            ->paginate(12);
        } else {
            $lembaga = Lembaga::findOrFail($id);
            $lembagaName = $lembaga->nama;
            $beritas = Berita::where('is_published', true)
                            ->where('tanggal_publish', '<=', now())
                            ->where('lembaga_id', $id)
                            ->with(['lembaga', 'author'])
                            ->orderBy('tanggal_publish', 'desc')
                            ->paginate(12);
        }
        
        return view('berita.lembaga', compact('beritas', 'lembaga', 'lembagaName'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lembagas = Lembaga::where('status', 'aktif')->get();
        return view('berita.create', compact('lembagas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'kategori' => 'required|string',
            'lembaga_id' => 'nullable|exists:lembaga,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean'
        ]);

        $data = $request->all();
        $data['author_id'] = auth()->id();
        
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('berita', 'public');
        }

        if ($request->status == 'published' && !$request->published_at) {
            $data['published_at'] = now();
        }

        Berita::create($data);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dibuat!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Berita $berita)
    {
        $lembagas = Lembaga::where('status', 'aktif')->get();
        return view('berita.edit', compact('berita', 'lembagas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'kategori' => 'required|string',
            'lembaga_id' => 'nullable|exists:lembaga,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($berita->featured_image) {
                Storage::disk('public')->delete($berita->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('berita', 'public');
        }

        if ($request->status == 'published' && !$berita->published_at && !$request->published_at) {
            $data['published_at'] = now();
        }

        $berita->update($data);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berita $berita)
    {
        // Delete associated image
        if ($berita->featured_image) {
            Storage::disk('public')->delete($berita->featured_image);
        }

        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}
