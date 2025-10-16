@extends('layout')

@php
use Illuminate\Support\Str;

@endphp


@section('konten')
<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header pb-0">
            <div class="row">
                <div class="col-md-6 d-flex align-items-center">
                    <div>
                        <h6 class="mb-1">Podcast</h6>
                        <p class="text-sm text-muted mb-0">Daftar podcast yang telah ditambahkan</p>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addPodcastModal">
                        <i class="fas fa-plus me-1"></i> Tambah Podcast
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-3">
            <div class="row">
                @forelse ($podcasts as $podcast)
                    @php
                        $videoId = getYoutubeId($podcast->youtube_url);
                    @endphp

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-blog card-plain shadow-sm h-100">
                            <div class="card-body px-3 pb-3">
                                @if($videoId)
                                    <div class="ratio ratio-16x9 mb-3">
                                        <iframe class="border-0"
                                                src="https://www.youtube.com/embed/{{ $videoId }}"
                                                title="YouTube video player" allowfullscreen
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                                    </div>
                                @endif
                                <h5 class="font-weight-bolder">{{ $podcast->judul }}</h5>
                                <p class="text-xs text-info mb-1">
                                    <i class="fas fa-tag me-1"></i> {{ $podcast->kategori ?? 'Tanpa Kategori' }}
                                </p>
                                <p class="text-sm text-muted mb-2">
                                    {{ Str::limit($podcast->deskripsi, 100) }}
                                </p>
                                @if($videoId)
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#videoModal{{ $podcast->id }}">
                                    <i class="fas fa-play me-1"></i> Tonton Modal
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Modal Video YouTube -->
                    @if($videoId)
                    <div class="modal fade" id="videoModal{{ $podcast->id }}" tabindex="-1"
                         aria-labelledby="videoModalLabel{{ $podcast->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="ratio ratio-16x9">
                                        <iframe class="border-0"
                                                src="https://www.youtube.com/embed/{{ $videoId }}"
                                                title="YouTube video player" allowfullscreen
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada podcast yang tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Podcast -->
<div class="modal fade" id="addPodcastModal" tabindex="-1" aria-labelledby="addPodcastLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('podcast.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addPodcastLabel">Tambah Podcast Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Podcast</label>
                        <input type="text" name="judul" id="judul" class="form-control" placeholder="Judul Podcast" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select" required>
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="Edukasi">Edukasi</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Hiburan">Hiburan</option>
                            <option value="Motivasi">Motivasi</option>
                            <option value="Berita">Berita</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="youtube_url" class="form-label">Link YouTube</label>
                        <input type="url" name="youtube_url" id="youtube_url" class="form-control"
                               placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Podcast</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
