@extends('layoutfrontend')

@section('kontenfrontend')
<!-- Header Start -->
<div class="container-fluid bg-primary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
        <h3 class="display-3 font-weight-bold text-white">Our Classes</h3>
        <div class="d-inline-flex text-white">
            <p class="m-0"><a class="text-white" href="/">Home</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Our Classes</p>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Class Start -->
<div class="container-fluid pt-5">
    <div class="container">
        <div class="text-center pb-4">
            <p class="section-title px-5"><span class="px-2">Popular Classes</span></p>
            <h1 class="mb-4">Classes for Your Kids</h1>
        </div>

        @php $pengajuan = $pengajuan ?? collect(); @endphp

        <div class="row">
            @foreach($kelas as $class)
            @php $pendaftaran = $pengajuan[$class->id] ?? null; @endphp
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img class="card-img-top rounded-top"
                        src="{{ $class->avatar ? asset('storage/'.$class->avatar) : asset('assets/img/default-avatar.png') }}"
                        alt="Kelas {{ $class->nama_kelas }}">

                    <div class="card-body bg-light text-center p-4 d-flex flex-column">
                        <h4 class="mb-3">{{ $class->nama_kelas }}</h4>

                        <div class="d-flex justify-content-center mb-3">
                            <small class="me-3">
                                <i class="fa fa-user text-primary me-1"></i> {{ $class->wali_kelas ?? 'Wali Kelas' }}
                            </small>
                            <small class="me-3">
                                <i class="fa fa-users text-primary me-1"></i> 40 Seats
                            </small>
                            <small>
                                <i class="fa fa-clock text-primary me-1"></i> 08:00 - 10:00
                            </small>
                        </div>

                        <p class="mb-4 text-muted">{{ \Illuminate\Support\Str::limit($class->deskripsi, 100) }}</p>

                        @if($pendaftaran && $pendaftaran->status === 'disetujui')
                        <a href="{{ route('detailkelas', ['id' => $class->id]) }}" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-1"></i> Masuk Kelas
                        </a>
                        @elseif($pendaftaran && $pendaftaran->status === 'diajukan')
                        <div>
                            <button class="btn btn-outline-secondary w-100" disabled>
                                <i class="fas fa-clock me-1"></i> Menunggu Persetujuan
                            </button>
                            <p class="text-muted small fst-italic mt-2">Menunggu konfirmasi admin</p>
                        </div>
                        @else
                        <!-- Tombol buka modal -->
                        <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal"
                            data-bs-target="#modalAjukanKelas{{ $class->id }}">
                            <i class="fas fa-paper-plane me-1"></i> Ajukan Bergabung
                        </button>

                        <!-- Modal Ajukan -->
                        <div class="modal fade" id="modalAjukanKelas{{ $class->id }}" tabindex="-1"
                            aria-labelledby="modalLabel{{ $class->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('ajukanKelas') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="kelas_id" value="{{ $class->id }}">

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel{{ $class->id }}">
                                                Ajukan Bergabung - {{ $class->nama_kelas }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="nis{{ $class->id }}">NIS</label>
                                                <input type="text" name="nis" class="form-control"
                                                    id="nis{{ $class->id }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="foto{{ $class->id }}">Foto Identitas</label>
                                                <input type="file" name="foto_identitas" class="form-control"
                                                    id="foto{{ $class->id }}" accept="image/*" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Kirim</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Class End -->

@endsection
