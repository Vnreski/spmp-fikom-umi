<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dosens = Dosen::all();

        $penilaians = Penilaian::with([
            'user',
            'dosen',
            'pertanyaan'
        ]);

        if($request->dosen_id)
        {
            $penilaians->where(
                'dosen_id',
                $request->dosen_id
            );
        }

        $penilaians = $penilaians->latest()->get();

        return view(
            'admin.laporan',
            compact(
                'penilaians',
                'dosens'
            )
        );
    }
    public function reset()
    {
        Penilaian::truncate();

        return back()->with(
            'success',
            'Semua data penilaian berhasil dihapus'
        );
}
}