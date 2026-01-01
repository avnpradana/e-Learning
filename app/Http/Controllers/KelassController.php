<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\UjianSoal;
use App\Models\VideoMateri;
use App\Models\SoalDetail;
use App\Models\JawabanSiswa;
use App\Models\PendaftaranKelas;
use Illuminate\Support\Facades\Auth;

class KelassController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();
        

        // Ambil pengajuan kelas siswa yang sedang login
        $pengajuan = PendaftaranKelas::where('user_id', Auth::id())
            ->get()
            ->keyBy('kelas_id');

        return view('frontend.kelas', [
            'title' => 'Kelas Management',
            'kelas' => $kelas,
            'pengajuan' => $pengajuan
        ]);
    }

   public function detailKelas($id)
    {
        // Ambil kelas + relasi yang dibutuhkan
        $kelas = Kelas::with([
            'materials',
            'guru',     // guru pembuat kelas
            'siswa'     // untuk cek apakah user sudah join
        ])->findOrFail($id);

        // Ambil daftar mapel dalam kelas
        $kelasmapel = KelasMapel::where('kelas_id', $id)->get();

        return view('frontend.detailkelas', [
            'title'       => 'Detail Kelas',
            'kelas'       => $kelas,
            'kelasmapel'  => $kelasmapel,
        ]);
    }

    public function detailmapel($id)
    {
        $kelas = KelasMapel::with(['ujianSoal.soalDetail', 'videoMateris'])->findOrFail($id);
        $userId = Auth::id();

        // Ambil ID ujian yang sudah dijawab user
        $ujianSudahDikerjakan = JawabanSiswa::where('user_id', $userId)
            ->select('soal_detail_id')
            ->distinct()
            ->pluck('soal_detail_id')
            ->toArray();

        return view('frontend.detailmapel', [
            'title' => 'Detail Mata Pelajaran',
            'kelas' => $kelas,
            'videoMateris' => $kelas->videoMateris,
            'ujian_sudah_dikerjakan' => $ujianSudahDikerjakan, // dikirim ke blade
        ]);
    }

    public function kerjakanSoal($id)
    {
        // Ambil data soal detail berdasarkan id
        $soal = SoalDetail::findOrFail($id);

        // Bisa juga ambil data ujian soal jika perlu
        $ujian = UjianSoal::with('soalDetails')->findOrFail($id);

        return view('frontend.kerjakansoal', compact('soal', 'ujian'));
    }
    public function submitJawaban(Request $request, $ujianId)
    {
        $user = Auth::user();
        $ujian = UjianSoal::with('soalDetails')->findOrFail($ujianId);
        $jawabanInput = $request->input('jawaban');

        $skor = 0;
        $jawabanBenar = 0;
        $jawabanSalah = 0;

        foreach ($ujian->soalDetails as $soal) {
            $jawaban = strtolower($jawabanInput[$soal->id] ?? '');
            $benar = strtolower($soal->jawaban_benar) === $jawaban;

            // Simpan jawaban ke DB
            JawabanSiswa::create([
                'user_id' => $user->id,
                'soal_id' => $ujian->id,
                'soal_detail_id' => $soal->id,
                'jawaban' => strtoupper($jawaban),
                'is_benar' => $benar,
            ]);

            // Hitung skor
            if ($benar) {
                $skor++;
                $jawabanBenar++;
            } else {
                $jawabanSalah++;
            }

            // Tambahkan info jawaban siswa ke soal (agar bisa diakses di blade)
            $soal->jawaban_user = $jawaban;
            $soal->is_correct = $benar;
        }

        $totalSoal = $ujian->soalDetails->count();

        return view('frontend.hasilujian', [
            'ujian' => $ujian,
            'skor' => $skor,
            'totalSoal' => $totalSoal,
            'jawabanBenar' => $jawabanBenar,
            'jawabanSalah' => $jawabanSalah,
        ]);
    }
    public function kerjakanUjian($ujian_id)
    {
        $ujian = UjianSoal::with('soalDetail')->findOrFail($ujian_id);

        // Cegah pengerjaan ulang
        $sudah = JawabanSiswa::where('user_id', Auth::id())
            ->whereIn('soal_detail_id', $ujian->soalDetail->pluck('id'))
            ->exists();

        if ($sudah) {
            return redirect()->back()->with('error', 'Anda sudah mengerjakan ujian ini.');
        }

        return view('frontend.kerjakansoal', compact('ujian'));
    }
    public function joinDenganKode(Request $request)
    {
        $request->validate([
            'kode_kelas' => 'required'
        ]);

        $kelas = Kelas::where('kode_kelas', $request->kode_kelas)->first();

        if (!$kelas) {
            return back()->with('error', 'Kode kelas tidak valid');
        }

        if ($kelas->siswa()->where('user_id', auth()->id())->exists()) {
            return back()->with('info', 'Kamu sudah tergabung di kelas ini');
        }

        $kelas->siswa()->attach(auth()->id());

        return back()->with('success', 'Berhasil masuk kelas 🎉');
    }

}
