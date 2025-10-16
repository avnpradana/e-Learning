<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetailkelasController extends Controller
{
    public function index()
    {
       $data = [
            'title' => 'Detail Kelas',
            
        ];
        return view('frontend.detailkelas', $data);

    }
}
