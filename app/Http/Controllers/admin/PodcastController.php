<?php
// app/Http/Controllers/PodcastController.php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PodcastController extends Controller
{
    public function index()
    {
        $podcasts = Podcast::latest()->get();
        return view('backend.podcast', [
            'title' => 'Podcast',
            'podcasts' => $podcasts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'youtube_url' => 'required|url',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'nullable|string|max:100',
        ]);

        $coverPath = $request->hasFile('cover') 
            ? $request->file('cover')->store('podcast_covers', 'public') 
            : null;

        Podcast::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'youtube_url' => $request->youtube_url,
            'cover' => $coverPath,
            'kategori' => $request->kategori,
        ]);

        return redirect()->back()->with('success', 'Podcast berhasil ditambahkan.');
    }
}
