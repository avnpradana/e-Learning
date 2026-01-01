<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiExport;

class NilaiController extends Controller
{
    public function exportExcel($ujianId)
    {
        return Excel::download(
            new NilaiExport($ujianId),
            'nilai-ujian.xlsx'
        );
    }
}
