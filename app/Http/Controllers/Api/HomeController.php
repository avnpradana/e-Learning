<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\User;
use App\Models\UjianSoal;
use App\Models\JawabanSiswa; // Import JawabanSiswa

class HomeController extends Controller
{
    /**
     * Mendapatkan data beranda untuk siswa yang login:
     * - Kelas yang disetujui
     * - Soal ujian yang belum dikerjakan
     * - Daftar guru
     */
    public function index()
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized. Silakan login.'], 401);
        }

        $user = Auth::user();
        $userId = $user->id;

        // Ambil kelas yang disetujui untuk user tersebut
        // Menggunakan with('pendaftaranKelas') untuk potensi tampilan di frontend
        $kelasDisetujui = Kelas::whereHas('pendaftaranKelas', function ($query) use ($userId) {
            $query->where('user_id', $userId)->where('status', 'disetujui');
        })->with('pendaftaranKelas')->get(); // Ambil relasi pendaftaran juga

        // Ambil ID kelas yang disetujui
        $kelasIds = $kelasDisetujui->pluck('id');

        // Ambil semua soal ujian dari kelas-kelas tersebut
        $semuaSoalDiKelas = UjianSoal::whereIn('kelas_id', $kelasIds)
            ->with(['soalDetail.jawabanSiswa' => function ($query) use ($userId) {
                // Hanya ambil jawaban siswa yang bersangkutan
                $query->where('user_id', $userId);
            }])
            ->get();

        // Filter soal yang belum dikerjakan (memastikan semua detail soal belum ada jawaban dari user)
        $soalBelumDikerjakan = $semuaSoalDiKelas->filter(function ($ujianSoal) use ($userId) {
            $sudahDijawab = $ujianSoal->soalDetail->pluck('jawabanSiswa')->flatten()->isNotEmpty();
            return !$sudahDijawab;
        })->values(); // Reset keys

        // Ambil daftar guru
        $guru = User::where('role', 'guru')->get(['id', 'name', 'avatar']);

        return response()->json([
            'title' => 'Home Data',
            'user' => $user->only('id', 'name', 'email', 'role', 'avatar'),
            'kelas_disetujui' => $kelasDisetujui,
            'soal_belum_dikerjakan' => $soalBelumDikerjakan->map(function ($ujian) {
                return $ujian->only('id', 'kelas_id', 'nama_ujian', 'keterangan');
            }),
            'guru' => $guru,
        ]);
    }
}
