@extends('layout')

@section('konten')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Daftar Pengajuan Kelas</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Siswa</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">NIS</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Kelas</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Foto</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengajuan as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $item->user->name }}</h6>
                                                <p class="text-xs text-secondary mb-0">{{ $item->user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><p class="text-sm font-weight-bold mb-0">{{ $item->nis }}</p></td>
                                    <td><p class="text-sm mb-0">{{ $item->kelas->nama_kelas }}</p></td>
                                    <td>
                                        @if($item->foto_identitas)
                                        <a href="{{ asset('storage/'.$item->foto_identitas) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$item->foto_identitas) }}" class="avatar avatar-sm rounded-circle me-2">
                                        </a>
                                        @else
                                        <span class="text-xs text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status === 'diajukan')
                                            <span class="badge bg-gradient-warning text-dark text-xs">Diajukan</span>
                                        @elseif($item->status === 'disetujui')
                                            <span class="badge bg-gradient-success text-xs">Disetujui</span>
                                        @else
                                            <span class="badge bg-gradient-danger text-xs">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($item->status === 'diajukan')
                                        <form method="POST" action="{{ route('admin.pengajuan.acc', $item->id) }}" class="form-acc d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-sm btn-success btn-acc">ACC</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.pengajuan.tolak', $item->id) }}" class="form-tolak d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-sm btn-danger btn-tolak">Tolak</button>
                                        </form>
                                        @else
                                            <span class="text-muted text-xs fst-italic">Diproses</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted text-sm">Belum ada pengajuan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tombol ACC
        document.querySelectorAll('.btn-acc').forEach(function (btn) {
            btn.addEventListener('click', function () {
                let form = this.closest('form');
                Swal.fire({
                    title: 'Setujui Pengajuan?',
                    text: "Siswa akan diizinkan masuk kelas.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, ACC'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Tombol Tolak
        document.querySelectorAll('.btn-tolak').forEach(function (btn) {
            btn.addEventListener('click', function () {
                let form = this.closest('form');
                Swal.fire({
                    title: 'Tolak Pengajuan?',
                    text: "Tindakan ini tidak bisa dibatalkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Tolak'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Notifikasi berhasil
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#3085d6',
            });
        @endif
    });
</script>
@endpush
