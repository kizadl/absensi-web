<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PresensiExport;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PresensiExportController extends Controller
{
    public function excel(Request $request)
    {
        return Excel::download(
            new PresensiExport($request),
            'presensi-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function pdf(Request $request)
    {
        $presensi = PresensiController::filteredQuery($request)->get();

        $pdf = Pdf::loadView('admin.presensi.pdf', compact('presensi'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('presensi-' . now()->format('Ymd-His') . '.pdf');
    }
}
