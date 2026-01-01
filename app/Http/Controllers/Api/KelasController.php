<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\UjianSoal;
use App\Models\SoalDetail;
use App\Models\JawabanSiswa;
use App\Models\PendaftaranKelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Facades\Log;

class KelasController extends Controller
{
    /**
     * Mendapatkan daftar semua kelas dan status pengajuan kelas user.
     */
    public function index()
    {
        $kelas = Kelas::all();
        $userId = Auth::id();

        // Ambil pengajuan kelas siswa yang sedang login
        $pengajuan = PendaftaranKelas::where('user_id', $userId)
            ->get(['kelas_id', 'status', 'nis']) // Hanya ambil field yang diperlukan
            ->keyBy('kelas_id');

        return response()->json([
            'title' => 'Daftar Kelas',
            'kelas' => $kelas,
            'pengajuan_status' => $pengajuan
        ]);
    }

    /**
     * Mendapatkan detail satu kelas.
     */
    public function detailKelas($id)
    {
        $kelas = Kelas::with('materials')->findOrFail($id);

        // Ambil daftar mapel terkait kelas ini
        $kelasmapel = KelasMapel::where('kelas_id', $id)->get();

        return response()->json([
            'title' => 'Detail Kelas',
            'kelas' => $kelas,
            'kelas_mapel' => $kelasmapel,
        ]);
    }

    /**
     * Mendapatkan detail satu mata pelajaran (mapel).
     */
    public function detailMapel($id)
    {
        $userId = Auth::id();

        // 1. Eager Load data utama: VideoMateris, Materials, UjianSoal, dan Soal Detail
        $kelasMapel = KelasMapel::with([
            'videoMateris',
            'materials', // <--- MENAMBAHKAN RELASI MATERIALS
            'ujianSoal' => function ($query) use ($userId) {
                $query->withCount('soalDetail');
            },
            'ujianSoal.soalDetail'
        ])->findOrFail($id);

        // --- LOGIKA PENGECEKAN UJIAN SUDAH DIKERJAKAN (Dipertahankan untuk efisiensi) ---
        $semuaSoalDetailIdUjian = $kelasMapel->ujianSoal->flatMap(function ($ujian) {
            return $ujian->soalDetail->pluck('id');
        })->toArray();

        $soalDetailDijawab = [];
        if (!empty($semuaSoalDetailIdUjian)) {
            $soalDetailDijawab = JawabanSiswa::where('user_id', $userId)
                ->whereIn('soal_detail_id', $semuaSoalDetailIdUjian)
                ->select('soal_detail_id')
                ->distinct()
                ->pluck('soal_detail_id')
                ->toArray();
        }

        // 2. Proses UjianSoal untuk menentukan status 'sudah_dikerjakan'
        $ujianData = $kelasMapel->ujianSoal->map(function ($ujian) use ($soalDetailDijawab) {
            $totalSoal = $ujian->soalDetail->count();

            $idSoalUjian = $ujian->soalDetail->pluck('id')->toArray();
            $soalDijawabUjianIni = count(array_intersect($idSoalUjian, $soalDetailDijawab));

            $sudahDikerjakan = ($totalSoal > 0 && $soalDijawabUjianIni == $totalSoal);

            return [
                'id' => $ujian->id,
                'judul_soal' => $ujian->judul_soal,
                'waktu_ujian' => $ujian->waktu_ujian,
                'total_soal' => $totalSoal,
                'sudah_dikerjakan' => $sudahDikerjakan,
            ];
        });

        // 3. Proses Materi Teks/Dokumen (Materials)
        $materialsData = $kelasMapel->materials->map(function ($materi) {
            // PERHATIAN: Di lingkungan Canvas/Production, Anda harus menggunakan URL yang lengkap
            // $materi->file_path harus dikonversi menjadi URL yang dapat diakses publik.
            $fileUrl = asset('storage/' . $materi->file_path);

            return [
                'id' => $materi->id,
                'judul' => $materi->judul,
                'file_url' => $fileUrl, // URL lengkap untuk diunduh/dilihat di Flutter
                'file_path_relative' => $materi->file_path, // Path relatif jika diperlukan
                'created_at' => $materi->created_at,
            ];
        });

        // 4. Kembalikan Response JSON yang diperbarui
        return response()->json([
            'message' => 'Detail mata pelajaran berhasil diambil.',
            'kelas_mapel' => $kelasMapel->only('id', 'kelas_id', 'judul_soal', 'deskripsi'),
            'video_materis' => $kelasMapel->videoMateris->map->only('id', 'judul', 'youtube_url', 'created_at'),
            'materials' => $materialsData, // <--- DATA MATERIALS DITAMBAHKAN
            'ujian_soal' => $ujianData,
        ], 200);
    }
    /**
     * Mendapatkan detail ujian untuk dikerjakan.
     */
    public function kerjakanUjian($ujian_id)
    {
        // Ambil data ujian beserta detail soalnya
        $ujian = UjianSoal::with('soalDetail')->findOrFail($ujian_id);
        $userId = Auth::id();

        // Hitung total soal
        $totalSoal = $ujian->soalDetail->count();

        // Hitung jumlah soal yang sudah dijawab oleh user
        $soalDijawabCount = JawabanSiswa::where('user_id', $userId)
            ->whereIn('soal_detail_id', $ujian->soalDetail->pluck('id'))
            ->distinct('soal_detail_id')
            ->count();

        // Cegah pengerjaan ulang jika sudah selesai
        if ($soalDijawabCount == $totalSoal && $totalSoal > 0) {
            return response()->json([
                'message' => 'Anda sudah mengerjakan ujian ini.'
            ], 409);
        }

        // Siapkan detail soal untuk dikirim ke frontend (tanpa kunci jawaban)
        $soalDetailsForTest = $ujian->soalDetail->map(function ($soal) {
            return $soal->only([
                'id',
                'ujian_id',
                'pertanyaan',        // Menggunakan 'pertanyaan' sesuai skema DB
                'pilihan_a',         // Menggunakan 'pilihan_a' sesuai skema DB
                'pilihan_b',
                'pilihan_c',
                'pilihan_d'
                // Pilihan E dihilangkan karena tidak ada di skema DB
            ]);
        });

        // Kembalikan data dalam format JSON
        return response()->json([
            'title' => 'Kerjakan Ujian',
            // Menggunakan 'judul_soal' sesuai skema DB
            'ujian' => $ujian->only('id', 'judul_soal'),
            'soal_details' => $soalDetailsForTest
        ]);
    }

    /**
     * Menyimpan jawaban siswa dan menghitung skor.
     */
    public function submitJawaban(Request $request, $ujianId)
    {
        // 1. Ambil data user yang sedang login
        $user = Auth::user();

        // 2. Ambil detail ujian beserta semua soal terkait (SoalDetail)
        $ujian = UjianSoal::with('soalDetail')->findOrFail($ujianId);

        // Menerima data jawaban dari Flutter. Format: [soal_detail_id => 'A'/'B'/'C'/'D']
        $jawabanInput = $request->input('jawaban');

        // 3. Validasi format input
        if (!is_array($jawabanInput)) {
            return response()->json(['message' => 'Format jawaban tidak valid.'], 400);
        }

        // 4. Pengecekan pengerjaan ulang (opsional, tergantung kebijakan Anda)
        $totalSoal = $ujian->soalDetail->count();
        $soalDijawabCount = JawabanSiswa::where('user_id', $user->id)
            ->whereIn('soal_detail_id', $ujian->soalDetail->pluck('id'))
            ->distinct('soal_detail_id')
            ->count();

        if ($soalDijawabCount == $totalSoal && $totalSoal > 0) {
            return response()->json([
                'message' => 'Anda sudah mengerjakan ujian ini. Hasil tidak dapat diubah.'
            ], 409);
        }

        $skor = 0;
        $jawabanBenar = 0;
        $jawabanSalah = 0;
        $hasilJawaban = [];

        // Mulai transaksi database untuk memastikan atomisitas
        DB::beginTransaction();

        try {
            // 5. Loop dan Proses Jawaban
            foreach ($ujian->soalDetail as $soal) {

                // Mengambil jawaban siswa dari array asosiatif ($jawabanInput)
                // Key yang digunakan adalah ID dari SoalDetail ($soal->id)
                $jawabanSiswa = strtoupper($jawabanInput[$soal->id] ?? '');

                // Menentukan apakah jawaban benar (case-insensitive)
                $benar = (strtoupper($soal->jawaban_benar) === $jawabanSiswa);

                // 6. Simpan jawaban ke DB
                JawabanSiswa::create([
                    'user_id' => $user->id,
                    'soal_id' => $ujian->id, // ID UjianSoal
                    'soal_detail_id' => $soal->id,
                    'jawaban' => $jawabanSiswa,
                    'is_benar' => $benar,
                ]);

                // 7. Hitung Skor
                if ($benar) {
                    $skor++;
                    $jawabanBenar++;
                } else if (!empty($jawabanSiswa)) {
                    $jawabanSalah++;
                }

                // Data detail jawaban (opsional)
                $hasilJawaban[] = [
                    'soal_id' => $soal->id,
                    'soal' => $soal->pertanyaan ?? $soal->soal,
                    'jawaban_siswa' => $jawabanSiswa,
                    'jawaban_benar' => $soal->jawaban_benar,
                    'is_correct' => $benar,
                ];
            }

            // Commit transaksi jika semua berhasil
            DB::commit();

            // 8. Hitung Nilai Akhir dan Kirim Respons
            $totalSoal = $ujian->soalDetail->count();
            $presentase = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100, 2) : 0;
            $nilaiAkhir = $skor; // Skor mentah

            return response()->json([
                'message' => 'Ujian berhasil diselesaikan.',
                'ujian' => $ujian->only('id', 'nama_ujian'),
                'skor' => $nilaiAkhir,
                'total_soal' => $totalSoal,
                'jawaban_benar' => $jawabanBenar,
                'presentase_benar' => $presentase,
            ], 201);
        } catch (Exception $e) {
            // Rollback transaksi jika terjadi kesalahan
            DB::rollback();

            // Logging error
            Log::error("Gagal submit jawaban [Ujian ID: $ujianId, User ID: {$user->id}]: " . $e->getMessage() . " Data Input: " . print_r($jawabanInput, true));

            // 9. Kirim respons error 500
            return response()->json([
                'message' => 'Gagal menyimpan jawaban ujian: Terjadi kesalahan server internal.',
                'error_detail' => $e->getMessage() // Hapus error_detail di mode produksi
            ], 500);
        }
    }

    /**
     * Mengajukan pendaftaran untuk bergabung ke kelas.
     */
    public function ajukanKelas(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nis' => 'required|string|max:20',
            // Untuk API, file harus dikirim sebagai multipart/form-data
            'foto_identitas' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $userId = Auth::id();
        $kelasId = $request->kelas_id;

        // Cek apakah sudah terdaftar
        $existing = PendaftaranKelas::where('user_id', $userId)
            ->where('kelas_id', $kelasId)
            ->first();

        if ($existing && $existing->status == 'disetujui') {
            return response()->json(['message' => 'Anda sudah disetujui untuk kelas ini.'], 400);
        }

        // Handle upload file
        $fotoPath = $request->file('foto_identitas')->store('foto_identitas', 'public');

        PendaftaranKelas::updateOrCreate(
            [
                'user_id' => $userId,
                'kelas_id' => $kelasId,
            ],
            [
                'status' => 'diajukan', // Selalu set ke diajukan jika diupdate/dibuat
                'nis' => $request->nis,
                'foto_identitas' => $fotoPath,
            ]
        );

        return response()->json(['message' => 'Pengajuan bergabung telah dikirim. Menunggu persetujuan.'], 201);
    }
}
