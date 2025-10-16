@extends('layout')

@section('konten')
<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header pb-0">
            <div class="row">
                <div class="col-6 d-flex align-items-center">
                    <div class="card-header pb-0 p-1">
                        <h6 class="mb-1">Kelas Mapel</h6>
                        <p class="text-sm">Daftar Kelas Mapel</p>
                    </div>
                </div>
                <div class="col-6 text-end">
                    <!-- Tombol di dalam konten -->
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kelas Mapel
                    </button>

                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        @foreach($kelasmapel as $mapel)
        <div class="col-lg-6 mb-lg-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="d-flex flex-column h-100">
                                <p class="mb-1 pt-2 text-bold">Walikelas: {{ $mapel->wali_kelas }}</p>
                                <h5 class="font-weight-bolder">{{ $mapel->nama_mapel }}</h5>
                                <p class="mb-5">
                                    {{ $mapel->deskripsi }}
                                </p>
                                <a class="text-body text-sm font-weight-bold mb-0 icon-move-right mt-auto"
                                    href="{{ route('admin.kelas.detail', ['id' => $mapel->id]) }}">
                                    Lihat Detail
                                    <i class="fas fa-arrow-right text-sm ms-1" aria-hidden="true"></i>
                                </a>


                            </div>
                        </div>
                        <div class="col-lg-5 ms-auto text-center mt-5 mt-lg-0">
                           
                        </div>



                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
<!-- Modal Tambah Mapel -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Tambah Mapel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('kelas.tambahmapel', $kelas->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label">Nama Mapel</label>
                        <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Mapel (opsional)</label>
                        <input class="form-control" type="file" id="gambar" name="gambar" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
       F     </form>
        </div>
    </div>
</div>

@endsection
