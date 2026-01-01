<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\VideoMateri;
use App\Models\UjianSoal;
use App\Models\SoalDetail;
use App\Models\JawabanSiswa;
use App\Models\PendaftaranKelas;
use App\Models\Material;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiExport;




class KelasController extends Controller
{
    private function onlyGuru()
    {
        if (auth()->user()->role !== 'guru') {
            abort(403, 'Akses hanya untuk guru');
        }
    }

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $kelas = Kelas::latest()->get();
        } else {
            $kelas = Kelas::where('guru_id', auth()->id())->latest()->get();
        }

        return view('backend.kelas', [
            'title' => 'Kelas Management',
            'kelas' => $kelas
        ]);
    }

    public function store(Request $request)
    {
        $this->onlyGuru();

        $data = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'deskripsi'  => 'nullable|string|max:500',
            'avatar'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $data['guru_id'] = auth()->id();
        $data['kode_kelas'] = 'KLS-' . strtoupper(substr(uniqid(), -6));

        Kelas::create($data);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dibuat');
    }

    public function show($id)
    {
        $kelas = Kelas::findOrFail($id);

        if (auth()->user()->role === 'guru' && $kelas->guru_id !== auth()->id()) {
            abort(403);
        }

        return view('backend.kelas_show', compact('kelas'));
    }

    public function tampilmapel($id)
    {
        $kelas = Kelas::with(['pengajuanSiswa.user'])->findOrFail($id);


        if (auth()->user()->role === 'guru' && $kelas->guru_id !== auth()->id()) {
            abort(403);
        }

        return view('backend.kelasmapel', [
            'title' => 'Detail Kelas',
            'kelas' => $kelas,
            'kelasmapel' => KelasMapel::where('kelas_id', $id)->get(),
        ]);
    }


    public function tambahmapel(Request $request, $id)
    {
        $this->onlyGuru();

        $kelas = Kelas::where('id', $id)
            ->where('guru_id', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'nama_mapel' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mapel', 'public');
        }

        $data['kelas_id'] = $kelas->id;

        KelasMapel::create($data);

        return back()->with('success', 'Mapel berhasil ditambahkan');
    }

    public function updateMapel(Request $request, $id)
    {
        $this->onlyGuru();

        $mapel = KelasMapel::findOrFail($id);
        $mapel->update($request->only('nama_mapel', 'deskripsi'));

        return back()->with('success', 'Mapel diperbarui');
    }

    public function hapusMapel($id)
    {
        $this->onlyGuru();
        KelasMapel::findOrFail($id)->delete();
        return back()->with('success', 'Mapel dihapus');
    }

    public function tambahVideoMateri(Request $request, $mapelId)
    {
        $this->onlyGuru();

        $request->validate([
            'judul' => 'required',
            'youtube_url' => 'required|url'
        ]);

        $mapel = KelasMapel::findOrFail($mapelId);

       
        if (auth()->user()->role === 'guru' &&
            $mapel->kelas->guru_id !== auth()->id()) {
            abort(403);
        }

        VideoMateri::create([
            'mapel_id' => $mapel->id, 
            'judul' => $request->judul,
            'youtube_url' => $request->youtube_url,
        ]);

        return back()->with('success', 'Video ditambahkan');
    }


    public function tambahSoal(Request $request, $id)
    {
        $this->onlyGuru();

        $request->validate([
            'judul_soal' => 'required',
            'waktu_ujian' => 'required|integer|min:1',
            'soal' => 'required|array|min:1',
        ]);

        $mapel = KelasMapel::findOrFail($id);

        $ujian = UjianSoal::create([
            'mapel_id' => $mapel->id,
            'kelas_id' => $mapel->kelas_id,
            'judul_soal' => $request->judul_soal,
            'waktu_ujian' => $request->waktu_ujian,
        ]);

        foreach ($request->soal as $s) {
            SoalDetail::create([
                'ujian_id' => $ujian->id,
                'pertanyaan' => $s['pertanyaan'],
                'pilihan_a' => $s['pilihan_a'],
                'pilihan_b' => $s['pilihan_b'],
                'pilihan_c' => $s['pilihan_c'],
                'pilihan_d' => $s['pilihan_d'],
                'jawaban_benar' => $s['jawaban_benar'],
            ]);
        }

        return back()->with('success', 'Soal ditambahkan');
    }

    public function hapussoal($id, $soalId)
    {
        $this->onlyGuru();
        UjianSoal::findOrFail($soalId)->delete();
        return back()->with('success', 'Soal dihapus');
    }

    public function updateSoal(Request $request, $id, $soalId)
    {
        $this->onlyGuru();

        UjianSoal::findOrFail($soalId)->update([
            'judul_soal' => $request->judul_soal,
            'waktu_ujian' => $request->waktu_ujian,
        ]);

        return back()->with('success', 'Soal diperbarui');
    }

    
    public function nilaiSiswa(Request $request)
    {
        $title = 'Nilai Siswa';
        $ujianIdTerpilih = $request->get('soal_id');

        $daftarUjian = UjianSoal::orderBy('created_at', 'desc')->get();

        $nilai = collect();
        $ranking = collect();

        if ($ujianIdTerpilih) {
            $nilai = DB::table('jawaban_siswa')
                ->join('users', 'users.id', '=', 'jawaban_siswa.user_id')
                ->where('jawaban_siswa.soal_id', $ujianIdTerpilih)
                ->select(
                    'users.id as user_id',
                    'users.name as nama_siswa',
                    DB::raw('SUM(is_benar) as jumlah_benar'),
                    DB::raw('COUNT(jawaban_siswa.id) as jumlah_soal_dijawab'),
                    DB::raw('(SUM(is_benar) / COUNT(jawaban_siswa.id)) * 100 as persentase')
                )
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('persentase')
                ->get();

            
            $ranking = $nilai->values();
        }

        return view('backend.nilai', compact(
            'nilai',
            'daftarUjian',
            'ujianIdTerpilih',
            'title',
            'ranking'
        ));
    }


    public function daftarPengajuan()
    {
        return view('backend.pengajuan', [
            'title' => 'Pengajuan Kelas',
            'pengajuan' => PendaftaranKelas::latest()->get()
        ]);
    }

    public function accPengajuan($id)
    {
        PendaftaranKelas::findOrFail($id)->update(['status' => 'disetujui']);
        return back()->with('success', 'Pengajuan disetujui');
    }

    public function tolakPengajuan($id)
    {
        PendaftaranKelas::findOrFail($id)->update(['status' => 'ditolak']);
        return back()->with('success', 'Pengajuan ditolak');
    }

    public function storemateri(Request $request)
    {
        $this->onlyGuru();
        
        $request->validate([
            'judul' => 'required',
            'file' => 'required|file',
            'mapel_id' => 'required|exists:kelas_mapels,id'
        ]);
        

        $path = $request->file('file')->store('materi', 'public');

        Material::create([
            'mapel_id' => $request->mapel_id,
            'judul' => $request->judul,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Materi ditambahkan');
    }

    public function destroy($id)
    {
        $this->onlyGuru();
        Material::findOrFail($id)->delete();
        return back()->with('success', 'Materi dihapus');
    }

    public function detailMapel($mapelId)
    {
    $mapel = KelasMapel::with([
        'videoMateris',
        'ujianSoal',
        'kelas'
    ])->findOrFail($mapelId);

    if (
        auth()->user()->role === 'guru' &&
        $mapel->kelas->guru_id !== auth()->id()
    ) {
        abort(403);
    }

    return view('backend.lihatkelas', [
        'title'  => 'Detail Mata Pelajaran',
        'kelas'  => $mapel->kelas,
        'mapel'  => $mapel,
        'video'  => $mapel->videoMateris,
        'ujian'  => $mapel->ujianSoal,
        'materi' => Material::where('mapel_id', $mapel->id)->get(),
    ]);
    }



    public function exportNilaiExcel($soalId)
    {
        return Excel::download(new NilaiExport($soalId), 'nilai-ujian.xlsx');
    }

}
