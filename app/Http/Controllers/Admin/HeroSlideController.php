<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'auth.admin']);
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slides = HeroSlide::ordered()->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.hero-slides.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['title', 'description', 'button_text', 'button_link', 'order', 'is_active']);
        
        // Upload image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero-slides', 'public');
            $data['image_path'] = $imagePath;
        }
        
        // Auto-generate order if not provided
        if (!$request->filled('order')) {
            $data['order'] = HeroSlide::max('order') + 1;
        }
        
        HeroSlide::create($data);
        
        return redirect()->route('admin.hero-slides.index')
                        ->with('success', 'Hero slide berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.show', compact('heroSlide'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HeroSlide $heroSlide)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['title', 'description', 'button_text', 'button_link', 'order', 'is_active']);
        
        // Upload new image if provided
        if ($request->hasFile('image')) {
            // Delete old image
            if ($heroSlide->image_path) {
                Storage::disk('public')->delete($heroSlide->image_path);
            }
            
            $imagePath = $request->file('image')->store('hero-slides', 'public');
            $data['image_path'] = $imagePath;
        }
        
        $heroSlide->update($data);
        
        return redirect()->route('admin.hero-slides.index')
                        ->with('success', 'Hero slide berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSlide $heroSlide)
    {
        // Delete image file
        if ($heroSlide->image_path) {
            Storage::disk('public')->delete($heroSlide->image_path);
        }
        
        $heroSlide->delete();
        
        return redirect()->route('admin.hero-slides.index')
                        ->with('success', 'Hero slide berhasil dihapus!');
    }
}
