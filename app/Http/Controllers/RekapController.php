<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index()
    {
        $rekap = Dosen::leftJoin(
                'penilaians',
                'dosens.id',
                '=',
                'penilaians.dosen_id'
            )
            ->select(
                'dosens.nama_dosen',
                DB::raw('AVG(nilai) as rata_rata')
            )
            ->groupBy(
                'dosens.id',
                'dosens.nama_dosen'
            )
            ->get();

        $labels = $rekap->pluck('nama_dosen');
        $nilai = $rekap->pluck('rata_rata');

        return view('admin.rekap', compact(
            'rekap',
            'labels',
            'nilai'
        ));
    }
}