<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $data= [
            'title' => 'Dashboard',
        ];
       return view('backend.dashboard',$data);
    }
}
