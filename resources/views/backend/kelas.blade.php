@extends('layout')

@section('konten')
<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header pb-0">
            <div class="row">
                <div class="col-6">
                    <h6 class="mb-1">Kelas</h6>
                    <p class="text-sm">Daftar Kelas</p>
                </div>

                {{-- HANYA GURU BISA TAMBAH KELAS --}}
                @if(auth()->user()->role === 'guru')
                <div class="col-6 text-end">
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addKelasModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kelas
                    </button>
                </div>
                @endif
            </div>
        </div>
        <div class="card-body p-3">
            <div class="row">
                @forelse ($kelas as $item)
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-blog card-plain h-100">

                        <div class="position-relative">
                            <img src="{{ $item->avatar ? asset('storage/'.$item->avatar) : asset('assets/img/default-avatar.png') }}"
                                class="img-fluid shadow border-radius-md kelas-img" alt="kelas">
                        </div>

                        <div class="card-body px-1 pb-0">

                            {{-- NAMA + KODE KELAS --}}
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $item->nama_kelas }}
                                </h5>

                                {{-- KODE KELAS (KECIL & RAPI) --}}
                                <span class="badge bg-light text-dark border cursor-pointer"
                                    onclick="navigator.clipboard.writeText('{{ $item->kode_kelas }}')"
                                    title="Klik untuk salin kode">
                                    {{ $item->kode_kelas }}
                                </span>
                            </div>

                            <p class="text-sm mb-3">
                                {{ $item->deskripsi }}
                            </p>

                            <div class="d-flex">
                                <a href="{{ route('kelas.mapel', $item->id) }}"
                                    class="btn btn-outline-primary btn-sm w-100 text-center">
                                    Detail Kelas
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada kelas</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH KELAS (HANYA GURU) --}}
@if(auth()->user()->role === 'guru')
<div class="modal fade" id="addKelasModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('kelas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Avatar</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif


<style>
    .kelas-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
    }

</style>

@endsection
