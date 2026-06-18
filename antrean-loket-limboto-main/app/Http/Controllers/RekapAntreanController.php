<?php

namespace App\Http\Controllers;

use App\Exports\ExportAntrean;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapAntreanController extends Controller
{
    public function index()
    {
        return view('pages.admin.rekap-antrean.index');
    }

    public function exportExcel(Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        return Excel::download(new ExportAntrean($tgl_awal, $tgl_akhir), 'rekap antrean '.$tgl_awal.'-'.$tgl_akhir.'.xlsx');
    }
}
