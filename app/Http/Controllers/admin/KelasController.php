<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\VideoMateri;
use App\Models\UjianSoal;
use App\Models\SoalDetail;
use App\Models\KelasMapel;
use App\Models\JawabanSiswa;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\PendaftaranKelas;
use App\Models\User;
use App\Models\Material;

class KelasController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Kelas Management',
            'kelas' => Kelas::with('users')->get()
        ];
        return view('backend.kelas', $data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'deskripsi'  => 'nullable|string|max:500',
            'avatar'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validatedData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Kelas::create($validatedData);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function mapeldetail($id)
    {
        $data = [
            'title' => 'Detail Kelas',
            'kelas' => Kelas::findOrFail($id), // pastikan kelas ditemukan
            'ujian_soal' => UjianSoal::with('soalDetail')->where('kelas_id', $id)->get(),
            'videoMateris' => VideoMateri::where('kelas_id', $id)->get(),
            'soalDetails' => SoalDetail::whereHas('ujianSoal', function($query) use ($id) {
                $query->where('kelas_id', $id);
            })->get(),
        ];

        return view('backend.kelasmapel', $data);
    }

    public function tampilmapel($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelasmapel = KelasMapel::where('kelas_id', $id)->get();

        return view('backend.kelasmapel', [
            'title' => 'Detail Kelas',
            'kelas' => $kelas,
            'kelasmapel' => $kelasmapel,
        ]);
    }

    public function tambahmapel(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nama_mapel' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama_mapel', 'deskripsi']);
        $data['kelas_id'] = $request->kelas_id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mapel_gambar', 'public');
        }

        KelasMapel::create($data);

        return redirect()->back()->with('success', 'Kelas Mapel berhasil ditambahkan!');
    }

    public function detailkelas($id)
    {
        $kelasMapel = KelasMapel::with('materials')->findOrFail($id);
        $guruList = User::where('role', 'guru')->get(); 
        

        return view('backend.lihatkelas', [
            'title' => 'Detail Mata Pelajaran',
            'kelas' => $kelasMapel,
            'ujian_soal' => UjianSoal::where('mapel_id', $id)->get(),
            'videoMateris' => VideoMateri::where('mapel_id', $id)->get(),
            'guruList' => $guruList,
        ]);
    }

    public function tambahVideoMateri(Request $request, $mapelId)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'youtube_url' => 'required|url'
        ]);

        VideoMateri::create([
            'mapel_id' => $mapelId,
            'judul' => $request->judul,
            'youtube_url' => $request->youtube_url
        ]);

        return redirect()->back()->with('success', 'Video materi berhasil ditambahkan.');
    }

    public function detailVideo($id)
    {
        $kelas = KelasMapel::with('videoMateris')->findOrFail($id);

        return view('backend.lihatkelas', [
            'title' => 'Detail Kelas',
            'kelas' => $kelas,
        ]);
    }

    public function tambahSoal(Request $request, $mapelId)
    {
        $request->validate([
            'judul_soal' => 'required|string|max:255',
            'waktu_ujian' => 'required|integer|min:1',
            'soal' => 'required|array|min:1',
            'soal.*.pertanyaan' => 'required|string',
            'soal.*.pilihan_a' => 'required|string',
            'soal.*.pilihan_b' => 'required|string',
            'soal.*.pilihan_c' => 'required|string',
            'soal.*.pilihan_d' => 'required|string',
            'soal.*.jawaban_benar' => 'required|in:A,B,C,D',
        ]);

        // Pastikan kelas mapel ada
        $kelasMapel = KelasMapel::findOrFail($mapelId);

        // Simpan data ujian soal
       $ujian = new UjianSoal();
        $ujian->mapel_id = $kelasMapel->id;
        $ujian->kelas_id = $kelasMapel->kelas_id; // ✅ tambahkan baris ini
        $ujian->judul_soal = $request->judul_soal;
        $ujian->waktu_ujian = $request->waktu_ujian;
        $ujian->save();


        // Simpan semua soal detail
        foreach ($request->soal as $item) {
            $soalDetail = new SoalDetail();
            $soalDetail->ujian_id = $ujian->id;
            $soalDetail->pertanyaan = $item['pertanyaan'];
            $soalDetail->pilihan_a = $item['pilihan_a'];
            $soalDetail->pilihan_b = $item['pilihan_b'];
            $soalDetail->pilihan_c = $item['pilihan_c'];
            $soalDetail->pilihan_d = $item['pilihan_d'];
            $soalDetail->jawaban_benar = $item['jawaban_benar'];
            $soalDetail->save();
        }

        return redirect()->back()->with('success', 'Soal berhasil ditambahkan.');
    }

    public function hapussoal($id)
    {
        $ujianSoal = UjianSoal::findOrFail($id);
        $ujianSoal->delete();

        return redirect()->back()->with('success', 'Ujian soal berhasil dihapus');
    }

    public function updateSoal(Request $request, $mapelId, $soalId)
    {
        $request->validate([
            'judul_soal' => 'required|string|max:255',
            'waktu_ujian' => 'required|integer|min:1',
        ]);

        $soal = UjianSoal::where('mapel_id', $mapelId)->findOrFail($soalId);
        $soal->judul_soal = $request->judul_soal;
        $soal->waktu_ujian = $request->waktu_ujian;
        $soal->save();

        return redirect()->back()->with('success', 'Soal berhasil diperbarui.');
    }

    public function updateMapel(Request $request, $id)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $mapel = KelasMapel::findOrFail($id);
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            $mapel->gambar = $request->file('gambar')->store('mapel_gambar', 'public');
        }

        $mapel->save();

        return redirect()->back()->with('success', 'Mapel berhasil diperbarui.');
    }


    public function hapusMapel($id)
    {
        $mapel = KelasMapel::findOrFail($id);
        $mapel->delete();

        return redirect()->back()->with('success', 'Mapel berhasil dihapus.');
    }
    public function nilaiSiswa(Request $request)
{
    $soalId = $request->get('soal_id'); // ambil soal_id dari query string

    $daftarSoal = DB::table('ujian_soal')->get();


    $nilai = collect();

     $jawabanSiswa = JawabanSiswa::whereHas('soalDetail', function ($q) use ($soalId) {
        $q->where('ujian_id', $soalId);
    })->get()->groupBy('user_id');

    if ($soalId) {
        $nilai = DB::table('jawaban_siswa')
    ->select(
        'jawaban_siswa.user_id',
        'users.name as nama_siswa',
        'ujian_soal.judul_soal',
        DB::raw('count(soal_detail.id) as jumlah_soal'),
        DB::raw('SUM(CASE WHEN jawaban_siswa.jawaban = soal_detail.jawaban_benar THEN 1 ELSE 0 END) as jumlah_benar'),
        DB::raw('ROUND((SUM(CASE WHEN jawaban_siswa.jawaban = soal_detail.jawaban_benar THEN 1 ELSE 0 END) / count(soal_detail.id)) * 100, 2) as persentase')
    )
    ->join('users', 'jawaban_siswa.user_id', '=', 'users.id')
    ->join('soal_detail', 'jawaban_siswa.soal_id', '=', 'soal_detail.id')
    ->join('ujian_soal', 'soal_detail.ujian_id', '=', 'ujian_soal.id')
    ->where('ujian_soal.id', $soalId)
    ->groupBy('jawaban_siswa.user_id', 'users.name', 'ujian_soal.judul_soal')
    ->get();

    }

    return view('backend.nilai', [
        'title' => 'Nilai Siswa per Soal',
        'nilai' => $nilai,
        'daftarSoal' => $daftarSoal,
        'jawabanSiswa' => $jawabanSiswa,
    ]);
}


public function daftarPengajuan()
{
    $pengajuan = PendaftaranKelas::with('user', 'kelas')->latest()->get();

    return view('backend.pengajuan', [
        'title' => 'Daftar Pengajuan Kelas',
        'pengajuan' => $pengajuan,
    ]);
}


public function accPengajuan($id)
{
    $pengajuan = PendaftaranKelas::findOrFail($id);
    $pengajuan->status = 'disetujui';
    $pengajuan->save();

    return redirect()->back()->with('success', 'Pengajuan berhasil disetujui.');
}

public function tolakPengajuan($id)
{
    $pengajuan = PendaftaranKelas::findOrFail($id);
    $pengajuan->status = 'ditolak';
    $pengajuan->save();

    return redirect()->back()->with('success', 'Pengajuan berhasil ditolak.');
}
public function setWaliKelas(Request $request, $id)
{
    $request->validate([
        'wali_kelas' => 'required|string|max:255'
    ]);

    $kelas = KelasMapel::findOrFail($id);
    $kelas->wali_kelas = $request->wali_kelas;
    $kelas->save();

    return redirect()->back()->with('success', 'Wali kelas berhasil diperbarui.');
}
    public function storemateri(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'required|file',
            'mapel_id' => 'required|exists:kelas_mapels,id',
        ]);

        $path = $request->file('file')->store('materi', 'public');

        Material::create([
            'mapel_id' => $request->mapel_id,
            'judul' => $request->judul,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Materi berhasil ditambahkan ke tabel materials.');
    }


}
