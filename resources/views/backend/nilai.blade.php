@extends('layout')

@section('konten')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header pb-0 bg-white">
            <div class="row">
                <div class="col-6 d-flex align-items-center">
                    <div class="card-header pb-0 p-1 bg-white border-0">
                        <h6 class="mb-1 text-secondary fw-semibold">Kelas Mapel</h6>
                        <p class="text-sm text-muted">Daftar Kelas Mapel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        @foreach ($nilai as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 hover-shadow" style="transition: box-shadow 0.3s ease; background-color: #f9fafb;">
               <div class="card-header bg-white rounded-top-4 px-4 py-3 border-bottom d-flex justify-content-center align-items-center">
    <h5 class="mb-0 text-dark fw-semibold">{{ $item->nama_siswa }}</h5>
</div>


                <div class="card-body px-4 py-3 d-flex flex-column">
                    <p class="text-muted mb-3 fst-italic text-center">{{ $item->judul_soal }}</p>


                    <div class="d-flex justify-content-between mb-4">
                        <div class="text-center">
<h6 class="mb-0 fw-semibold text-success">{{ $item->jumlah_benar }}</h6>
                            <small class="text-muted">Jawaban Benar</small>
                        </div>
                        <div class="text-center">
                            <h6 class="mb-0 fw-semibold text-primary">{{ $item->jumlah_soal }}</h6>
                            <small class="text-muted">Total Soal</small>
                        </div>
                        <div class="text-center">
    <h6 class="mb-0 fw-semibold {{ $item->persentase >= 75 ? 'text-success' : 'text-danger' }}">
        {{ $item->persentase }}
    </h6>
    <small class="text-muted">Nilai</small>
</div>

                    </div>

                   <button class="btn btn-outline-secondary align-self-center px-4 fw-semibold" data-bs-toggle="modal"
    data-bs-target="#detailJawabanModal{{ $item->user_id }}">
    <i class="bi bi-eye me-2"></i> Lihat Jawaban
</button>

                </div>
            </div>
        </div>

        <!-- Modal Detail Jawaban -->
        <div class="modal fade" id="detailJawabanModal{{ $item->user_id }}" tabindex="-1"
            aria-labelledby="detailJawabanLabel{{ $item->user_id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="detailJawabanLabel{{ $item->user_id }}">
                            Detail Jawaban - {{ $item->nama_siswa }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-group list-group-flush">
                            @if(isset($jawabanSiswa[$item->user_id]))
                            @foreach($jawabanSiswa[$item->user_id] as $jawaban)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Soal ID: {{ $jawaban->soalDetail->id }} - Jawaban:
                                <strong>{{ $jawaban->jawaban }}</strong>
                                @if($jawaban->jawaban == $jawaban->soalDetail->jawaban_benar)
                                <span class="badge bg-success rounded-pill">Benar</span>
                                @else
                                <span class="badge bg-danger rounded-pill">Salah</span>
                                @endif
                            </li>
                            @endforeach
                            @else
                            <li class="list-group-item text-center text-muted fst-italic">Tidak ada jawaban.</li>
                            @endif
                        </ul>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary px-4 fw-semibold"
                            data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </div>
</div>

<style>
    /* Efek hover bayangan lembut */
    .hover-shadow:hover {
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.08) !important;
        cursor: pointer;
        transition: box-shadow 0.3s ease;
    }

    /* Typography halus */
    h5, h6 {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
</style>
@endsection
