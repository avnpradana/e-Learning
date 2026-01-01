<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NilaiExport implements FromCollection, WithHeadings
{
    protected $soal_id;

    public function __construct($soal_id)
    {
        $this->soal_id = $soal_id;
    }

    public function collection()
    {
        return DB::table('jawaban_siswa')
            ->join('users', 'users.id', '=', 'jawaban_siswa.user_id')
            ->where('jawaban_siswa.soal_id', $this->soal_id)
            ->select(
                'users.name as Nama Siswa',
                DB::raw('SUM(is_benar) as Nilai')
            )
            ->groupBy('users.name')
            ->get();
    }

    public function headings(): array
    {
        return ['Nama Siswa', 'Nilai'];
    }
}
