<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pinjem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanExport;
use PDF;
use Carbon\Carbon;

class AdminLaporanController extends Controller
{

    public function index(Request $request)
    {
        $query = Pinjem::with(['user']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->tanggal) $query->whereDate('mulai', $request->tanggal);

        $peminjaman = $query->orderBy('created_at', 'desc')->get();

        return view('admin.laporan.index', compact('peminjaman'));
    }

    public function exportPDF(Request $request)
    {
        $query = Pinjem::with(['user']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->tanggal) $query->whereDate('mulai', $request->tanggal);

        $peminjaman = $query->get();

        $tanggalFile = $request->tanggal
            ? Carbon::parse($request->tanggal)->translatedFormat('d-F-Y')
            : now()->translatedFormat('d-F-Y');
        $tanggalFile = str_replace(' ', '-', $tanggalFile);

        $pdf = \PDF::loadView('admin.laporan.pdf', [
            'peminjaman' => $peminjaman,
            'tanggal' => $request->tanggal,
            'penanggung_jawab' => auth()->user()->nama ?? auth()->user()->name
        ]);

        return $pdf->download('laporan-peminjaman-' . $tanggalFile . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $tanggalFile = $request->tanggal
            ? Carbon::parse($request->tanggal)->translatedFormat('d-F-Y')
            : now()->translatedFormat('d-F-Y');
        $tanggalFile = str_replace(' ', '-', $tanggalFile);

        return Excel::download(
            new PeminjamanExport($request->status, $request->tanggal),
            'laporan-peminjaman-' . $tanggalFile . '.xlsx'
        );
    }

 
}