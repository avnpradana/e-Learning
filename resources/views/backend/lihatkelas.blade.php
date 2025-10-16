@extends('layout')

@section('konten')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header pb-0 px-3">
                    <h6 class="mb-0">Kelas Information</h6>
                </div>
                <div class="card-body pt-4 p-3">
                    <ul class="list-group">
                        <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                            <div class="d-flex flex-column">
                                <h6 class="mb-3 text-sm">{{ $kelas->wali_kelas ?? '-' }}</h6>
                                <span class="mb-2 text-xs">Nama Mapel:
                                    <span class="text-dark font-weight-bold ms-sm-2">{{ $kelas->nama_mapel }}</span>
                                </span>
                                <span class="mb-2 text-xs">Deskripsi Mapel:
                                    <span class="text-dark ms-sm-2 font-weight-bold">{{ $kelas->deskripsi }}</span>
                                </span>
                            </div>
                            <div class="ms-auto text-end">
                                <a href="#" class="btn btn-link text-primary px-3 mb-0" data-bs-toggle="modal"
                                    data-bs-target="#modalWaliKelas{{ $kelas->id }}">
                                    <i class="fas fa-user-edit text-primary me-2"></i>Set Wali Kelas
                                </a>
                                <!-- Modal Pilih Wali Kelas -->
                                <div class="modal fade" id="modalWaliKelas{{ $kelas->id }}" tabindex="-1"
                                    aria-labelledby="modalWaliLabel{{ $kelas->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('mapel.setWaliKelas', $kelas->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalWaliLabel{{ $kelas->id }}">Pilih
                                                        Wali Kelas</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="wali_kelas_{{ $kelas->id }}">Wali Kelas</label>
                                                        <select name="wali_kelas" id="wali_kelas_{{ $kelas->id }}"
                                                            class="form-select" required>
                                                            <option value="" disabled selected>-- Pilih Guru --</option>
                                                            @foreach($guruList as $guru)
                                                            <option value="{{ $guru->name }}"
                                                                {{ $kelas->wali_kelas === $guru->name ? 'selected' : '' }}>
                                                                {{ $guru->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary" type="submit">Simpan</button>
                                                    <button class="btn btn-secondary" type="button"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <a href="javascript:;"
                                    class="btn btn-link text-danger text-gradient px-3 mb-0 btn-delete"
                                    data-id="{{ $kelas->id }}" data-url="{{ route('mapel.hapus', $kelas->id) }}">
                                    <i class="far fa-trash-alt me-2"></i>Delete
                                </a>

                                <a href="#" class="btn btn-link text-dark px-3 mb-0" data-bs-toggle="modal"
                                    data-bs-target="#modalEditMapel{{ $kelas->id }}">
                                    <i class="fas fa-pencil-alt text-dark me-2"></i>Edit
                                </a>

                                <!-- Modal Edit Mapel -->
                                <div class="modal fade" id="modalEditMapel{{ $kelas->id }}" tabindex="-1"
                                    aria-labelledby="modalEditMapelLabel{{ $kelas->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('mapel.update', $kelas->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditMapelLabel{{ $kelas->id }}">
                                                        Edit Mapel</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="nama_mapel_{{ $kelas->id }}" class="form-label">Nama
                                                            Mapel</label>
                                                        <input type="text" class="form-control"
                                                            id="nama_mapel_{{ $kelas->id }}" name="nama_mapel"
                                                            value="{{ $kelas->nama_mapel }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="deskripsi_{{ $kelas->id }}"
                                                            class="form-label">Deskripsi</label>
                                                        <textarea class="form-control" id="deskripsi_{{ $kelas->id }}"
                                                            name="deskripsi" rows="3">{{ $kelas->deskripsi }}</textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="gambar_{{ $kelas->id }}" class="form-label">Gambar
                                                            (opsional)</label>
                                                        <input type="file" class="form-control"
                                                            id="gambar_{{ $kelas->id }}" name="gambar" accept="image/*">
                                                        @if($kelas->gambar)
                                                        <small>Gambar saat ini:</small><br>
                                                        <img src="{{ asset('storage/' . $kelas->gambar) }}"
                                                            alt="Gambar Mapel"
                                                            style="max-width: 150px; margin-top: 10px;">
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan
                                                        Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header pb-0 p-3">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Video Materi</h6>
                        </div>
                        <div class="col-6 text-end">
                            <button class="btn btn-outline-primary btn-sm mb-0" data-bs-toggle="modal"
                                data-bs-target="#addVideoModal">
                                + Materi
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 pb-0" style="max-height: 179px; overflow-y: auto;">
                    <ul class="list-group">
                        @forelse($kelas->videoMateris as $video)
                        <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
                            <div class="d-flex flex-column">
                                <h6 class="mb-1 text-dark font-weight-bold text-sm">{{ $video->judul }}</h6>
                                <a href="{{ $video->youtube_url }}" class="text-xs text-primary"
                                    target="_blank">{{ $video->youtube_url }}</a>
                            </div>
                            <div class="d-flex align-items-center text-sm">
                                <button class="btn btn-link text-dark text-sm mb-0 px-0 ms-4" data-bs-toggle="modal"
                                    data-bs-target="#modalVideo{{ $video->id }}">
                                    <i class="fas fa-play-circle text-lg me-1"></i>
                                </button>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="modalVideo{{ $video->id }}" tabindex="-1"
                                aria-labelledby="modalLabel{{ $video->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel{{ $video->id }}">{{ $video->judul }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="ratio ratio-16x9">
                                                <iframe
                                                    src="https://www.youtube.com/embed/{{ getYoutubeId($video->youtube_url) }}"
                                                    frameborder="0" allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted">Belum ada video materi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0 p-3">
                            <div class="row">
                                <div class="col-6 d-flex align-items-center">
                                    <h6 class="mb-0">Tambahkan Soal</h6>
                                </div>
                                <div class="col-6 text-end">
                                    <a class="btn bg-gradient-dark mb-0" data-bs-toggle="modal"
                                        data-bs-target="#modalTambahSoal">
                                        <i class="fas fa-plus"></i>&nbsp;&nbsp;Tambahkan Soal baru
                                    </a>
                                </div>
                                <!-- Modal -->
                                <div class="modal fade" id="modalTambahSoal" tabindex="-1"
                                    aria-labelledby="modalTambahSoalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <form action="{{ route('kelas.tambah-soal', $kelas->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalTambahSoalLabel">Tambah Soal</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    {{-- Judul Soal --}}
                                                    <div class="form-group mb-3">
                                                        <label for="judul_soal">Judul Soal / Judul Ujian</label>
                                                        <input type="text" name="judul_soal" id="judul_soal"
                                                            class="form-control"
                                                            placeholder="Contoh: Ujian Tengah Semester" required>
                                                    </div>

                                                    <div id="container-soal">
                                                        <!-- Soal pertama (index ke-0) -->
                                                        <div class="soal-item border rounded p-3 mb-3">
                                                            <h6>Soal ke-1</h6>
                                                            <div class="form-group mb-2">
                                                                <label>Pertanyaan</label>
                                                                <textarea name="soal[0][pertanyaan]"
                                                                    class="form-control" required></textarea>
                                                            </div>
                                                            <div class="form-group mb-2">
                                                                <label>Pilihan Jawaban</label>
                                                                <input type="text" name="soal[0][pilihan_a]"
                                                                    class="form-control mb-1" placeholder="Pilihan A"
                                                                    required>
                                                                <input type="text" name="soal[0][pilihan_b]"
                                                                    class="form-control mb-1" placeholder="Pilihan B"
                                                                    required>
                                                                <input type="text" name="soal[0][pilihan_c]"
                                                                    class="form-control mb-1" placeholder="Pilihan C"
                                                                    required>
                                                                <input type="text" name="soal[0][pilihan_d]"
                                                                    class="form-control mb-1" placeholder="Pilihan D"
                                                                    required>
                                                            </div>
                                                            <div class="form-group mb-3">
                                                                <label>Jawaban Benar</label>
                                                                <select name="soal[0][jawaban_benar]"
                                                                    class="form-control" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    <option value="A">A</option>
                                                                    <option value="B">B</option>
                                                                    <option value="C">C</option>
                                                                    <option value="D">D</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button" class="btn btn-outline-primary mb-3"
                                                        id="tambahSoal">+ Tambah Soal</button>

                                                    <div class="form-group mb-3">
                                                        <label for="waktu_ujian">Waktu Mengerjakan Semua Soal
                                                            (menit)</label>
                                                        <input type="number" name="waktu_ujian" id="waktu_ujian"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Semua
                                                        Soal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Judul Ujian</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                Waktu Ujian</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                Status</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 text-center">
                                                Detail siswa</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 text-center">
                                                Detail</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 text-center">
                                                Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ujian_soal as $u)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 align-items-center">
                                                    <h6 class="mb-0 text-sm">{{ $u->judul_soal }}</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-sm font-weight-bold mb-0">{{ $u->waktu_ujian }} menit</p>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-gradient-primary text-uppercase text-xs font-weight-bold">aktif</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="align-middle text-center">
                                                    <a href="{{ route('admin.nilai.siswa', ['soal_id' => $u->id]) }}"
                                                        class="btn btn-sm btn-outline-warning">
                                                        Nilai Siswa
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="align-middle text-center">
                                                <button type="button" class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailSoal{{ $u->id }}">
                                                    Detail
                                                </button>
                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-link text-secondary mb-0 p-0" type="button"
                                                        id="dropdownMenu{{ $u->id }}" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v text-xs"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end"
                                                        aria-labelledby="dropdownMenu{{ $u->id }}">
                                                        <li>
                                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                                data-bs-target="#modalEditSoal{{ $u->id }}">
                                                                <i class="fa fa-edit me-2"></i> Edit
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <form
                                                                action="{{ route('kelas.hapus-soal', [$kelas->id, $u->id]) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Yakin ingin menghapus ujian ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="dropdown-item text-danger" type="submit">
                                                                    <i class="fa fa-trash-alt me-2"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                            @foreach ($ujian_soal as $u)
                                            <div class="modal fade" id="modalEditSoal{{ $u->id }}" tabindex="-1"
                                                aria-labelledby="modalEditSoalLabel{{ $u->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <form
                                                            action="{{ route('kelas.update-soal', [$kelas->id, $u->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')

                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="modalEditSoalLabel{{ $u->id }}">
                                                                    Edit Soal: {{ $u->judul_soal }}
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="judul_soal_{{ $u->id }}"
                                                                        class="form-label">Judul Soal</label>
                                                                    <input type="text" class="form-control"
                                                                        id="judul_soal_{{ $u->id }}" name="judul_soal"
                                                                        value="{{ $u->judul_soal }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="waktu_ujian_{{ $u->id }}"
                                                                        class="form-label">Waktu Ujian (menit)</label>
                                                                    <input type="number" class="form-control"
                                                                        id="waktu_ujian_{{ $u->id }}" name="waktu_ujian"
                                                                        value="{{ $u->waktu_ujian }}" required>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary">Simpan
                                                                    Perubahan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach

                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Modal detail soal --}}
                            @foreach ($ujian_soal as $u)
                            <div class="modal fade" id="modalDetailSoal{{ $u->id }}" tabindex="-1"
                                aria-labelledby="modalDetailSoalLabel{{ $u->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                    <div class="modal-content border-0 shadow rounded-4"
                                        style="background-color: #f9f9f9;">
                                        {{-- Header --}}
                                        <div class="modal-header rounded-top-4" style="background-color: #e6eef5;">
                                            <h5 class="modal-title fw-semibold text-dark"
                                                id="modalDetailSoalLabel{{ $u->id }}">
                                                Detail Soal: {{ $u->judul_soal }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Tutup"></button>
                                        </div>

                                        {{-- Body --}}
                                        <div class="modal-body px-4 py-4">
                                            @if ($u->soaldetail && $u->soaldetail->count())
                                            @foreach ($u->soaldetail as $index => $soal)
                                            <div class="card mb-4 border-0 shadow-sm rounded-3"
                                                style="background-color: #ffffff;">
                                                <div class="card-body">
                                                    <h6 class="fw-bold text-secondary mb-3">Soal {{ $index + 1 }}</h6>
                                                    <p class="mb-3 text-dark">{{ $soal->pertanyaan }}</p>
                                                    <div class="ps-2">
                                                        <div class="mb-2"><span class="fw-bold">A.</span>
                                                            {{ $soal->pilihan_a }}</div>
                                                        <div class="mb-2"><span class="fw-bold">B.</span>
                                                            {{ $soal->pilihan_b }}</div>
                                                        <div class="mb-2"><span class="fw-bold">C.</span>
                                                            {{ $soal->pilihan_c }}</div>
                                                        <div class="mb-2"><span class="fw-bold">D.</span>
                                                            {{ $soal->pilihan_d }}</div>
                                                    </div>
                                                    <div class="mt-3">
                                                        <span
                                                            class="badge rounded-pill bg-light text-dark border px-3 py-2">
                                                            Jawaban Benar: <strong>{{ $soal->jawaban_benar }}</strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                            @else
                                            <div class="alert alert-light border text-center">
                                                Soal belum tersedia untuk ujian ini.
                                            </div>
                                            @endif
                                        </div>

                                        {{-- Footer --}}
                                        <div class="modal-footer bg-white border-top-0 rounded-bottom-4">
                                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                                                data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Materi Management Section --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0 p-3">
                            <div class="row">
                                <div class="col-6 d-flex align-items-center">
                                    <h6 class="mb-0">Tambahkan Materi</h6>
                                </div>
                                <div class="col-6 text-end">
                                    <a class="btn bg-gradient-dark mb-0" data-bs-toggle="modal"
                                        data-bs-target="#addMaterialModal">
                                        <i class="fas fa-plus"></i>&nbsp;&nbsp;Tambahkan Soal baru
                                    </a>
                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    <div class="table-responsive p-0">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Judul Materi</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        File</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Tanggal</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 text-center">
                                                        Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kelas->materials as $material)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex px-2 align-items-center">
                                                            <h6 class="mb-0 text-sm">{{ $material->judul }}</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ asset('storage/' . $material->file_path) }}"
                                                            target="_blank" class="btn btn-sm btn-info">
                                                            Lihat File
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <p class="text-sm font-weight-bold mb-0">
                                                            {{ $material->created_at->format('d M Y') }}</p>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <form
                                                            action="{{ route('admin.materials.destroy', $material->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach

                                                @if($kelas->materials->isEmpty())
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada materi
                                                        ditambahkan.</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Modal Tambah Materi --}}
                    <div class="modal fade" id="addMaterialModal" tabindex="-1" aria-labelledby="addMaterialModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.materials.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="mapel_id" value="{{ $kelas->id }}">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addMaterialModalLabel">Tambah Materi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="judul" class="form-label">Judul Materi</label>
                                            <input type="text" class="form-control" id="judul" name="judul" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="file" class="form-label">File Materi</label>
                                            <input type="file" class="form-control" id="file" name="file" required>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                </div>
{{-- modal tambah vidio --}}
<div class="modal fade" id="addVideoModal" tabindex="-1" aria-labelledby="addVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addVideoModalLabel">Tambah Materi Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('kelas.tambahVideoMateri', $kelas->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Video</label>
                        <input type="text" class="form-control" id="judul" name="judul"
                            placeholder="Contoh: Pengantar Laravel" required>
                    </div>
                    <div class="mb-3">
                        <label for="youtube_url" class="form-label">YouTube URL</label>
                        <input type="url" class="form-control" id="youtube_url" name="youtube_url"
                            placeholder="https://www.youtube.com/watch?v=xxxx" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

                {{-- Script for adding questions dynamically --}}
                <script>
                    let indexSoal = 1;

                    document.getElementById('tambahSoal').addEventListener('click', function () {
                        const container = document.getElementById('container-soal');

                        const soalHTML = `
    <div class="soal-item border rounded p-3 mb-3">
        <h6>Soal ke-${indexSoal + 1}</h6>
        <div class="form-group mb-2">
            <label>Pertanyaan</label>
            <textarea name="soal[${indexSoal}][pertanyaan]" class="form-control" required></textarea>
        </div>
        <div class="form-group mb-2">
            <label>Pilihan Jawaban</label>
            <input type="text" name="soal[${indexSoal}][pilihan_a]" class="form-control mb-1" placeholder="Pilihan A" required>
            <input type="text" name="soal[${indexSoal}][pilihan_b]" class="form-control mb-1" placeholder="Pilihan B" required>
            <input type="text" name="soal[${indexSoal}][pilihan_c]" class="form-control mb-1" placeholder="Pilihan C" required>
            <input type="text" name="soal[${indexSoal}][pilihan_d]" class="form-control mb-1" placeholder="Pilihan D" required>
        </div>
        <div class="form-group mb-3">
            <label>Jawaban Benar</label>
            <select name="soal[${indexSoal}][jawaban_benar]" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>
        </div>
    </div>
    `;

                        container.insertAdjacentHTML('beforeend', soalHTML);
                        indexSoal++;
                    });

                </script>

                {{-- Alerts --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        document.querySelectorAll('.btn-delete').forEach(function (button) {
                            button.addEventListener('click', function () {
                                const url = this.getAttribute('data-url');

                                Swal.fire({
                                    title: "Are you sure?",
                                    text: "You won't be able to revert this!",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonColor: "#3085d6",
                                    cancelButtonColor: "#d33",
                                    confirmButtonText: "Yes, delete it!"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        Swal.fire({
                                            title: "Deleted!",
                                            text: "Your file has been deleted.",
                                            icon: "success",
                                            showConfirmButton: false,
                                            timer: 1500
                                        }).then(() => {
                                            const form = document.createElement(
                                                'form');
                                            form.method = 'POST';
                                            form.action = url;

                                            const csrfToken = document
                                                .querySelector(
                                                    'meta[name="csrf-token"]')
                                                .getAttribute(
                                                    'content');

                                            form.innerHTML = `
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                        `;

                                            document.body.appendChild(form);
                                            form.submit();
                                        });
                                    }
                                });
                            });
                        });
                    });

                </script>

                @endsection
