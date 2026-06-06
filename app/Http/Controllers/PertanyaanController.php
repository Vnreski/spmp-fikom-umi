<?php

namespace App\Http\Controllers;

use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class PertanyaanController extends Controller
{
    public function index()
    {
        $pertanyaans = Pertanyaan::latest()->get();

        return view('pertanyaan.index', compact('pertanyaans'));
    }

    public function create()
    {
        return view('pertanyaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required'
        ]);

        Pertanyaan::create($request->all());

        return redirect('/admin/pertanyaan')
            ->with('success','Data berhasil ditambahkan');
    }

    public function edit(Pertanyaan $pertanyaan)
    {
        return view('pertanyaan.edit', compact('pertanyaan'));
    }

    public function update(Request $request, Pertanyaan $pertanyaan)
    {
        $request->validate([
            'pertanyaan' => 'required'
        ]);

        $pertanyaan->update($request->all());

        return redirect('/admin/pertanyaan')
            ->with('success','Data berhasil diubah');
    }

    public function destroy(Pertanyaan $pertanyaan)
    {
        $pertanyaan->delete();

        return redirect('/admin/pertanyaan')
            ->with('success','Data berhasil dihapus');
    }
}