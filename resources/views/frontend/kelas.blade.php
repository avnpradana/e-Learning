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

        <div class="row">
            @foreach($kelas as $class)

            @php
                $sudahGabung = auth()->check()
                    ? $class->siswa()->where('user_id', auth()->id())->exists()
                    : false;

                $modalId = 'modalJoinKelas'.$class->id;
            @endphp

            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">

                    <img class="card-img-top rounded-top"
                        src="{{ $class->avatar ? asset('storage/'.$class->avatar) : asset('assets/img/default-avatar.png') }}"
                        alt="Kelas {{ $class->nama_kelas }}">

                    <div class="card-body bg-light text-center p-4 d-flex flex-column">
                        <h4 class="mb-3">{{ $class->nama_kelas }}</h4>

                        <div class="d-flex justify-content-center mb-3">
                            <small class="me-3">
                                <i class="fa fa-user text-primary me-1"></i>
                                {{ $class->waliKelas->name ?? 'Wali Kelas' }}
                            </small>
                            <small class="me-3">
                                <i class="fa fa-users text-primary me-1"></i> 40 Seats
                            </small>
                            <small>
                                <i class="fa fa-clock text-primary me-1"></i> 08:00 - 10:00
                            </small>
                        </div>

                        <p class="mb-4 text-muted">
                            {{ \Illuminate\Support\Str::limit($class->deskripsi, 100) }}
                        </p>

                        {{-- === TOMBOL DINAMIS === --}}
                        @if($sudahGabung)
                            <a href="{{ route('detailkelas', $class->id) }}"
                               class="btn btn-success w-100 mt-auto">
                                <i class="fas fa-door-open me-1"></i> Masuk Kelas
                            </a>
                        @else
                            <button class="btn btn-outline-primary w-100 mt-auto"
                                    data-bs-toggle="modal"
                                    data-bs-target="#{{ $modalId }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Gabung Kelas
                            </button>
                        @endif

                    </div>
                </div>
            </div>

            {{-- MODAL JOIN KELAS --}}
            <div class="modal fade" id="{{ $modalId }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Gabung Kelas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form method="POST" action="{{ route('kelas.join.kode') }}">
                            @csrf
                            <div class="modal-body">
                                <label class="form-label">Kode Kelas</label>
                                <input type="text"
                                       name="kode_kelas"
                                       class="form-control"
                                       placeholder="Contoh: KLS-A4323232D"
                                       required>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-primary w-100">
                                    <i class="fas fa-sign-in-alt me-1"></i> Gabung
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            @endforeach
        </div>
    </div>
</div>
<!-- Class End -->

@endsection
