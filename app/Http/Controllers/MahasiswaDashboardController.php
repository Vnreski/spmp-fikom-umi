<?php

namespace App\Http\Controllers;

class MahasiswaDashboardController extends Controller
{
    public function index()
    {
        return view('mahasiswa.dashboard');
    }
}