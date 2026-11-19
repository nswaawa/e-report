<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('warga.laporan.index');
    }
    public function create()
    {
        return view('warga.laporan.create');
    }
}
