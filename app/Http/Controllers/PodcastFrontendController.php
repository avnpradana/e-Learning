<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;

class PodcastFrontendController extends Controller
{
    public function index()
    {
        $podcasts = Podcast::latest()->get();

        return view('frontend.podcast', compact('podcasts'));
    }
}
