<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\Material;
use App\Models\VideoMateri;
use App\Models\Podcast;
use App\Models\PendaftaranKelas;

class DashboardController extends Controller
{
    public function index()
    {
        return view('backend.dashboard', [
            'title'          => 'Dashboard',
            'metrics' => [
                'siswa'     => User::where('role', 'siswa')->count(),
                'guru'      => User::where('role', 'guru    ')->count(),
                'kelas'     => Kelas::count(),
                'mapel'     => KelasMapel::count(),
                'materi'    => Material::count(),
                'video'     => VideoMateri::count(),
                'podcast'   => Podcast::count(),
            ],
            'pendaftaranTerbaru' => PendaftaranKelas::with(['user','kelas'])
                                        ->latest()->take(6)->get(),

           
            'chart' => [
                'labels' => ['Sen','Sel','Rab','Kam','Jum','Sab','Min'],
                'activity' => [15, 30, 18, 40, 22, 10, 27],
                'ujian'    => [5, 8, 3, 12, 6, 4, 7],
            ]
        ]);
    }
}
