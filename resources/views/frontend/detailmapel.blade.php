@extends('layoutfrontend')
@section('kontenfrontend')

<!-- Header -->
<div class="container-fluid bg-primary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
        <h3 class="display-3 font-weight-bold text-white">Our Classes</h3>
        <div class="d-inline-flex text-white">
            <p class="m-0"><a class="text-white" href="/">Home</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Detail Kelas</p>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Detail Kelas Start -->
<div class="container py-5">
    <!-- Info Mapel -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-dark">{{ $kelas->nama_mapel }}</h1>
        <hr class="w-25 mx-auto mb-3 border-primary">
        <p class="text-muted fs-5 w-75 mx-auto">{{ $kelas->deskripsi }}</p>
    </div>

    <div class="row gy-5">
        <!-- Video Materi -->
        <div class="col-lg-6 mb-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary mb-4">📺 Video Materi</h5>

                    @if($videoMateris->count())
                    @foreach($videoMateris as $video)
                    <div class="mb-4 p-3 bg-light rounded d-flex justify-content-between align-items-center shadow-sm">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $video->judul }}</h6>
                            <small class="text-muted">Klik untuk menonton video</small>
                        </div>
                        <button class="btn btn-outline-primary rounded-circle" data-bs-toggle="modal"
                            data-bs-target="#modalVideo{{ $video->id }}" title="Tonton Video">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>

                    <!-- Modal Video -->
                    <div class="modal fade" id="modalVideo{{ $video->id }}" tabindex="-1"
                        aria-labelledby="modalLabel{{ $video->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 900px;">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                <div class="modal-header text-white rounded-top" style="background-color: #97dfea">
                                    <h5 class="modal-title" id="modalLabel{{ $video->id }}">{{ $video->judul }}</h5>
                                    <button type="button" class="btn btn-link text-white p-0" data-bs-dismiss="modal"
                                        aria-label="Tutup" style="font-size: 1rem; line-height: 1;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="modal-body p-3">
                                    @php
                                    $embedUrl = str_replace('watch?v=', 'embed/', $video->youtube_url);
                                    @endphp
                                    <div
                                        style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 0 0 1rem 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
                                        <iframe src="{{ $embedUrl }}" title="{{ $video->judul }}" allowfullscreen
                                            style="position: absolute; top: 0; left: 0; width: 100%; height: 80vh; border: none; border-radius: 0 0 1rem 1rem;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="alert alert-warning mb-0">Belum ada video materi yang tersedia.</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Materi Tertulis -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-info mb-4">📚 Materi Tertulis</h5>

                    @if($kelas->materials && $kelas->materials->count())
                    @foreach($kelas->materials as $materi)
                    <div class="mb-4 p-3 bg-light rounded shadow-sm">
                        <h6 class="fw-bold text-dark mb-1">{{ $materi->judul }}</h6>

                        {{-- Preview Gambar --}}
                        @if(Str::endsWith($materi->file_path, ['.jpg', '.jpeg', '.png', '.gif']))
                        <img src="{{ asset('storage/' . $materi->file_path) }}" alt="{{ $materi->judul }}"
                            class="img-fluid rounded my-2" style="max-height: 250px;">
                        @endif

                        {{-- Tombol Lihat/Unduh File --}}
                        <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary mt-2">
                            📂 Lihat / Unduh File
                        </a>
                    </div>
                    @endforeach
                    @else
                    <div class="alert alert-warning mb-0">Belum ada materi tertulis yang tersedia.</div>
                    @endif
                </div>
            </div>
        </div>


        <!-- Soal / Kuis -->
        <div class="col-12 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-secondary mb-4">📝 Soal / Kuis</h5>

                    @if($kelas->ujianSoal && $kelas->ujianSoal->count())
                    <div class="list-group">
                        @foreach($kelas->ujianSoal as $ujian)
                        <div
                            class="list-group-item d-flex justify-content-between align-items-center rounded shadow-sm mb-3 py-3">
                            <div>
                                <h6 class="fw-bold mb-1 text-primary">
                                    <i class="bi bi-journal-text me-1"></i> {{ $ujian->judul_soal }}
                                </h6>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>Waktu: {{ $ujian->waktu_ujian }} menit
                                </small>
                            </div>

                            @php
                            $sudah = \App\Models\JawabanSiswa::where('user_id', Auth::id())
                            ->whereIn('soal_id', $ujian->soalDetail->pluck('id'))
                            ->exists();
                            @endphp

                            @if($sudah)
                            <span
                                class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold disabled d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i> Selesai
                            </span>
                            @else
                            <a href="{{ route('kerjakanUjian', $ujian->id) }}"
                                class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-flex align-items-center gap-2 shadow-sm">
                                <i class="bi bi-pencil-square"></i> Kerjakan
                            </a>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-info mb-0">Belum ada soal atau kuis di mapel ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Detail Kelas End -->

@endsection
