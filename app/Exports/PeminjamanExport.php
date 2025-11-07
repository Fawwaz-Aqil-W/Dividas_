<?php

namespace App\Exports;

use App\Models\Pinjem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $status;
    protected $tanggal;

    public function __construct($status = null, $tanggal = null)
    {
        $this->status = $status;
        $this->tanggal = $tanggal;
    }

    // dipanggil dari controller untuk export PDF
    public function exportPDF(Request $request)
    {
        $query = Pinjem::with(['user']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->tanggal) $query->whereDate('mulai', $request->tanggal);

        $data = $query->get();

        $tanggalFile = $request->tanggal
            ? Carbon::parse($request->tanggal)->translatedFormat('d-F-Y')
            : now()->translatedFormat('d-F-Y');
        $tanggalFile = str_replace(' ', '-', $tanggalFile);

        $pdf = \PDF::loadView('admin.laporan.pdf', [
            'peminjaman' => $data,
            'tanggal' => $request->tanggal,
            'penanggung_jawab' => auth()->user()->nama ?? auth()->user()->name
        ]);

        return $pdf->download('laporan-pinjaman-' . $tanggalFile . '.pdf');
    }

    // dipanggil dari controller untuk export Excel
    public function exportExcel(Request $request)
    {
        $tanggalFile = $request->tanggal
            ? Carbon::parse($request->tanggal)->translatedFormat('d-F-Y')
            : now()->translatedFormat('d-F-Y');
        $tanggalFile = str_replace(' ', '-', $tanggalFile);

        return \Excel::download(
            new \App\Exports\PeminjamanExport($request->status, $request->tanggal),
            'laporan-pinjaman-' . $tanggalFile . '.xlsx'
        );
    }

    public function collection()
    {
        $query = Pinjem::with(['user']);

        if ($this->status) {
            $query->where('status', $this->status);
        }
        if ($this->tanggal) {
            $query->whereDate('mulai', $this->tanggal);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pemohon',
            'Jumlah',
            'Tujuan',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Status',
            'ACC/Ditolak Oleh',
            'Waktu ACC/Ditolak',
            'Keterangan'
        ];
    }

    public function map($pinjaman): array
    {
        static $i = 1;

        $mulai = $pinjaman->mulai ? Carbon::parse($pinjaman->mulai)->translatedFormat('d F Y H:i') : '-';
        $selesai = $pinjaman->selesai ? Carbon::parse($pinjaman->selesai)->translatedFormat('d F Y H:i') : '-';

        // Ambil nama pemohon (kompatibel nama/nama lama)
        $pemohon = $pinjaman->user->nama ?? $pinjaman->user->name ?? '-';

        // Ambil nama admin yang ACC/DITOLAK
        $admin = '-';
        if ($pinjaman->status === 'disetujui' && $pinjaman->disetujui_oleh) {
            $adminUser = \App\Models\User::find($pinjaman->disetujui_oleh);
            $admin = $adminUser ? ($adminUser->nama ?? $adminUser->name) : '-';
        } elseif ($pinjaman->status === 'ditolak' && $pinjaman->ditolak_oleh) {
            $adminUser = \App\Models\User::find($pinjaman->ditolak_oleh);
            $admin = $adminUser ? ($adminUser->nama ?? $adminUser->name) : '-';
        }

        $accWaktu = '-';
        if ($pinjaman->status === 'disetujui' && $pinjaman->disetujui_pada) {
            $accWaktu = Carbon::parse($pinjaman->disetujui_pada)->translatedFormat('d F Y H:i');
        } elseif ($pinjaman->status === 'ditolak' && $pinjaman->ditolak_pada) {
            $accWaktu = Carbon::parse($pinjaman->ditolak_pada)->translatedFormat('d F Y H:i');
        }

        return [
            $i++,
            $pemohon,
            number_format($pinjaman->jumlah ?? 0, 2, ',', '.'),
            $pinjaman->tujuan ?? ($pinjaman->alasan ?? '-'),
            $mulai,
            $selesai,
            $pinjaman->status,
            $admin,
            $accWaktu,
            $pinjaman->alasan_ditolak ?? '-'
        ];
    }
}