<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Pertanyaan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    public function index()
    {
        $dosens = Dosen::all();
        $pertanyaans = Pertanyaan::all();

        return view(
            'mahasiswa.kuesioner',
            compact('dosens','pertanyaans')
        );
    }

    public function store(Request $request)
    {
        $cek = Penilaian::where('user_id', auth()->id())
            ->where('dosen_id', $request->dosen_id)
            ->exists();

        if($cek)
        {
            return back()->with(
                'error',
                'Anda sudah mengisi kuesioner untuk dosen ini'
            );
        }

        foreach($request->nilai as $pertanyaan_id => $nilai)
        {
            Penilaian::create([
                'user_id' => auth()->id(),
                'dosen_id' => $request->dosen_id,
                'pertanyaan_id' => $pertanyaan_id,
                'nilai' => $nilai
            ]);
        }

        return redirect('/mahasiswa/dashboard')
            ->with('success', 'Penilaian berhasil disimpan');
    }
}