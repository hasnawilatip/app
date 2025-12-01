<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\BeritaLembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index($lembagaId, Request $request)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $query = BeritaLembaga::where('lembaga_id', $lembaga->id)->with('author');

        // Filter by category
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by title or content
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $berita = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('lembaga.berita.index', compact('berita', 'lembaga'));
    }

    public function create($lembagaId)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $kategoriOptions = [
            'pengumuman' => 'Pengumuman',
            'kegiatan' => 'Kegiatan',
            'prestasi' => 'Prestasi',
            'informasi' => 'Informasi',
            'artikel' => 'Artikel'
        ];

        return view('lembaga.berita.create', compact('kategoriOptions', 'lembaga'));
    }

    public function store($lembagaId, Request $request)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'konten' => 'required|string',
            'kategori' => 'required|in:pengumuman,kegiatan,prestasi,informasi,artikel',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tags' => 'nullable|string',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published'
        ]);

        $data = $request->except(['gambar_utama', 'galeri', 'tags']);
        $data['lembaga_id'] = $lembaga->id;
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($request->judul);
        $data['is_featured'] = $request->has('is_featured');
        $data['allow_comments'] = $request->has('allow_comments');

        // Handle tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        // Set published date if status is published
        if ($request->status === 'published') {
            $data['published_at'] = now();
        }

        // Handle main image upload
        if ($request->hasFile('gambar_utama')) {
            $data['gambar_utama'] = $request->file('gambar_utama')->store('berita/gambar-utama', 'public');
        }

        // Handle gallery upload
        $galeri = [];
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                $galeri[] = $file->store('berita/galeri', 'public');
            }
        }
        $data['galeri'] = $galeri;

        $berita = BeritaLembaga::create($data);

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', 'Berita berhasil dibuat.');
    }

    public function show($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->with('author')
            ->findOrFail($id);

        // Increment views count
        $berita->increment('views_count');

        return view('lembaga.berita.show', compact('berita', 'lembaga'));
    }

    public function edit($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $kategoriOptions = [
            'pengumuman' => 'Pengumuman',
            'kegiatan' => 'Kegiatan',
            'prestasi' => 'Prestasi',
            'informasi' => 'Informasi',
            'artikel' => 'Artikel'
        ];

        return view('lembaga.berita.edit', compact('berita', 'kategoriOptions', 'lembaga'));
    }

    public function update($lembagaId, Request $request, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'konten' => 'required|string',
            'kategori' => 'required|in:pengumuman,kegiatan,prestasi,informasi,artikel',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tags' => 'nullable|string',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published'
        ]);

        $data = $request->except(['gambar_utama', 'galeri', 'tags']);
        $data['slug'] = Str::slug($request->judul);
        $data['is_featured'] = $request->has('is_featured');
        $data['allow_comments'] = $request->has('allow_comments');

        // Handle tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        } else {
            $data['tags'] = null;
        }

        // Set published date if status changed to published
        if ($request->status === 'published' && $berita->status !== 'published') {
            $data['published_at'] = now();
        }

        // Handle main image upload
        if ($request->hasFile('gambar_utama')) {
            // Delete old image
            if ($berita->gambar_utama) {
                Storage::disk('public')->delete($berita->gambar_utama);
            }
            $data['gambar_utama'] = $request->file('gambar_utama')->store('berita/gambar-utama', 'public');
        }

        // Handle gallery upload
        if ($request->hasFile('galeri')) {
            // Delete old gallery images
            if ($berita->galeri) {
                foreach ($berita->galeri as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $galeri = [];
            foreach ($request->file('galeri') as $file) {
                $galeri[] = $file->store('berita/galeri', 'public');
            }
            $data['galeri'] = $galeri;
        }

        $berita->update($data);

        // Handle action from form
        if ($request->action === 'save_and_publish' && $berita->status === 'draft') {
            $berita->update(['status' => 'published', 'published_at' => now()]);
        }

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        // Delete associated files
        if ($berita->gambar_utama) {
            Storage::disk('public')->delete($berita->gambar_utama);
        }
        
        if ($berita->galeri) {
            foreach ($berita->galeri as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $berita->delete();

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function publish($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $berita->update([
            'status' => 'published',
            'published_at' => now()
        ]);

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', 'Berita berhasil dipublikasikan.');
    }

    public function unpublish($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $berita->update(['status' => 'draft']);

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', 'Berita berhasil dijadikan draft.');
    }

    public function toggleFeatured($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $berita = BeritaLembaga::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $berita->update(['is_featured' => !$berita->is_featured]);

        $message = $berita->is_featured ? 'Berita berhasil dijadikan unggulan.' : 'Berita berhasil dihapus dari unggulan.';

        return redirect()->route('lembaga.berita.index', ['lembaga' => $lembaga->id])
            ->with('success', $message);
    }
}
