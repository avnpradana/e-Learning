<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\PendaftaranKelas;
use App\Models\User;
use App\Models\UjianSoal;

class HomeController extends Controller
{



public function index()
{
    $user = Auth::user();
    $userId = $user->id;

    // Ambil kelas yang disetujui untuk user tersebut
    $kelasDisetujui = Kelas::whereHas('pendaftaranKelas', function ($query) use ($userId) {
        $query->where('user_id', $userId)->where('status', 'disetujui');
    })->get();

    // Ambil ID kelas yang disetujui
    $kelasIds = $kelasDisetujui->pluck('id');

    // Ambil semua soal ujian dari kelas-kelas tersebut yang belum dikerjakan oleh user
    $soalBelumDikerjakan = UjianSoal::whereIn('kelas_id', $kelasIds)
    ->whereDoesntHave('soaldetail.jawabanSiswa', function ($query) use ($userId) {
        $query->where('user_id', $userId);
    })
    ->get();

    $guru = User::where('role', 'guru')->get();


    return view('frontend.home', [
        'title' => 'Home',
        'kelasDisetujui' => $kelasDisetujui,
        'soalBelumDikerjakan' => $soalBelumDikerjakan,
        'guru' => $guru,
    ]);
}

}
