@extends('layout')

@section('konten')
<div class="container-fluid py-4">

    <div class="card mb-4">

        {{-- HEADER --}}
        <div class="card-header pb-0">
            <div class="row align-items-center">
                <div class="col-6">
                    <h6 class="mb-1">Mata Pelajaran</h6>
                    <p class="text-sm mb-0">Daftar Mata Pelajaran</p>
                </div>

                {{-- HANYA GURU PEMBUAT KELAS --}}
                @if(auth()->user()->role === 'guru' && auth()->id() === $kelas->guru_id)
                <div class="col-6 text-end">
                    <a href="#" class="btn btn-link text-primary px-3 mb-0" data-bs-toggle="modal"
                        data-bs-target="#pengajuanModal{{ $kelas->id }}">
                        <i class="fas fa-user-edit me-2"></i>Siswa yang bergabung
                    </a>


                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addMapelModal">
                        <i class="fas fa-plus me-1"></i> Tambah Mapel
                    </button>

                </div>
                @endif
            </div>
        </div>

        {{-- BODY (INI YANG TADI HILANG) --}}
        <div class="card-body p-3">

            <div class="row">
                @forelse($kelasmapel as $mapel)
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-blog card-plain h-100">

                        {{-- GAMBAR MAPEL --}}
                        <div class="position-relative">
                            <img src="{{ $mapel->gambar
                                    ? asset('storage/'.$mapel->gambar)
                                    : asset('assets/img/default-avatar.png') }}"
                                class="img-fluid shadow border-radius-md mapel-img" alt="mapel">
                        </div>

                        <div class="card-body px-1 pb-0">
                            <h5 class="font-weight-bolder">
                                {{ $mapel->nama_mapel }}
                            </h5>

                            <p class="text-sm mb-3">
                                {{ $mapel->deskripsi }}
                            </p>
                            @if(auth()->user()->role === 'guru' && auth()->id() === $kelas->guru_id)
                            <a href="{{ route('mapel.detail', $mapel->id) }}"
                                class="btn btn-outline-primary btn-sm w-100">
                                Lihat Detail Mapel
                            </a>

                            @endif
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada mata pelajaran</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

</div>

{{-- MODAL TAMBAH MAPEL --}}
@if(auth()->user()->role === 'guru' && auth()->id() === $kelas->guru_id)
<div class="modal fade" id="addMapelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('kelas.tambahmapel', $kelas->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Mapel</label>
                        <input type="text" name="nama_mapel" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Mapel</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endif
<div class="modal fade" id="pengajuanModal{{ $kelas->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- HEADER --}}
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">
                    Daftar Siswa Kelas
                    <span class="text-muted fw-normal">— {{ $kelas->nama_kelas }}</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body pt-3">

                @if($kelas->siswa && $kelas->siswa->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="small text-uppercase text-muted border-bottom">
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Email</th>
                                <th class="text-end">Tanggal Bergabung</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->siswa as $siswa)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $siswa->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ ucfirst($siswa->role ?? 'Siswa') }}
                                    </small>
                                </td>

                                <td class="text-muted">
                                    {{ $siswa->email }}
                                </td>

                                <td class="text-end text-muted small">
                                    {{ $siswa->pivot->created_at->translatedFormat('d F Y') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    Belum ada siswa yang bergabung di kelas ini
                </div>
                @endif

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-light px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>


        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('click', function (e) {

        if (e.target.classList.contains('btn-acc')) {
            e.preventDefault();
            let form = e.target.closest('form');
            Swal.fire({
                title: 'Setujui Pengajuan?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, ACC',
                confirmButtonColor: '#198754'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

        if (e.target.classList.contains('btn-tolak')) {
            e.preventDefault();
            let form = e.target.closest('form');
            Swal.fire({
                title: 'Tolak Pengajuan?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Tolak',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

    });

</script>
@endpush




@endsection

@push('styles')
<style>
    .mapel-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
    }

</style>
@endpush
