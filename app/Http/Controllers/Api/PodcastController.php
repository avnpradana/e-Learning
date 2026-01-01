<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    /**
     * Mendapatkan daftar podcast terbaru.
     */
    public function index()
    {
        // Ambil semua podcast terbaru
        $podcasts = Podcast::latest()->get();

        return response()->json([
            'title' => 'Daftar Podcast',
            'podcasts' => $podcasts
        ]);
    }
}
