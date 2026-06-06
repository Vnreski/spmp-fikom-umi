<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Dosen;
use Illuminate\Support\Facades\DB;

class PdfController extends Controller
{
    public function export()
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

        $pdf = Pdf::loadView(
            'admin.pdf',
            compact('rekap')
        );

        return $pdf->download(
            'Laporan_Penjaminan_Mutu.pdf'
        );
    }
}