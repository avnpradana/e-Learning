@extends('layoutfrontend')

@section('kontenfrontend')
<div class="container-fluid bg-primary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
        <h3 class="display-3 font-weight-bold text-white">Podcast</h3>
        <div class="d-inline-flex text-white">
            <p class="m-0"><a class="text-white" href="{{ url('/') }}">Home</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Podcast</p>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="text-center pb-4">
        <p class="section-title px-5"><span class="px-2">Our Podcasts</span></p>
        <h1 class="mb-4">Inspirasi & Edukasi Lewat Suara</h1>
    </div>

    <div class="row">
        @forelse ($podcasts as $podcast)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">{{ $podcast->judul }}</h5>
                    <p class="card-text text-muted" style="font-size: 0.9rem;">{{ Str::limit($podcast->deskripsi, 100) }}</p>
                </div>
                <div class="ratio ratio-16x9 px-3 pb-3">
                    <iframe src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::after($podcast->youtube_url, 'v=') }}" 
                            title="YouTube video"
                            allowfullscreen></iframe>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada podcast yang tersedia.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
