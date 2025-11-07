<?php

namespace App\Http\Controllers;

use App\Models\Pinjem;
use App\Models\Cicilan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Notifikasi; 
use Barryvdh\DomPDF\Facade\Pdf;



class PinjemController extends Controller
{
    public function create()
    {
        // form pengajuan pinjaman
        return view('pinjem.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jumlah' => 'required|numeric|min:1000',
            'tenor_bulan' => 'required|integer|min:1',
            'tujuan' => 'nullable|string|max:500',
            'mulai' => 'nullable|date',
        ]);

        $mulai = $validated['mulai'] ?? now()->toDateString();

        // sederhana: hitung total dan angsuran bulanan
        $jumlah = $validated['jumlah'];
        $tenor = $validated['tenor_bulan'];

        // hitung fee platform: > 200.000 => 5% ; <= 200.000 => tetap 10.000
        $fee = $jumlah > 200000 ? round(($jumlah * 0.05)/$tenor, 2) : 10000;

        $angsuran = round(($jumlah + $fee) / $tenor, 2);

        $pinjaman = Pinjem::create([
            'user_id' => auth()->id(),
            'jumlah' => $jumlah,
            'tenor_bulan' => $tenor,
            'angsuran_bulanan' => $angsuran,
            'fee' => $fee,
            'mulai' => $mulai,
            'tujuan' => $validated['tujuan'] ?? null,
            'status' => 'pending'
        ]);

        // buat jadwal cicilan sederhana (jatuh tempo setiap 1 bulan)
        for ($i = 1; $i <= $tenor; $i++) {
            $jatuh_tempo = Carbon::parse($mulai)->addMonths($i);
            Cicilan::create([
                'pinjaman_id' => $pinjaman->id,
                'jumlah' => $angsuran,
                'jatuh_tempo' => $jatuh_tempo,
                'status' => 'belum_dibayar'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan pinjaman terkirim. Menunggu verifikasi admin.',
            'pinjaman' => $pinjaman
        ]);
    }

    public function status()
    {
        $pinjaman = Pinjem::where('user_id', auth()->id())
            ->with('cicilan')
            ->orderByDesc('created_at')
            ->get();

        return view('pinjem.status', compact('pinjaman'));
    }

    public function bayarCicilan(Request $request, $cicilanId)
    {
        $c = Cicilan::findOrFail($cicilanId);
        if ($c->status === 'lunas') {
            return back()->with('error', 'Cicilan sudah dibayar.');
        }
        // validasi file bukti (opsional)
        $request->validate(['bukti_pembayaran' => 'nullable|image|max:2048']);

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti-cicilan', 'public');
            $c->bukti_pembayaran = '/storage/' . $path;
        }

        $c->dibayar_pada = now();
        $c->status = 'lunas';
        $c->save();

        // jika semua cicilan lunas, set pinjaman selesai
        $pinjaman = $c->pinjaman;
        if ($pinjaman->cicilan()->where('status', '!=', 'lunas')->count() == 0) {
            $pinjaman->status = 'selesai';
            $pinjaman->save();
        }

        return back()->with('success', 'Pembayaran cicilan berhasil dikirim.');
    }

    // endpoint untuk kalender: kembalikan jadwal cicilan (due dates)
    public function getCalendar()
    {
        $events = Cicilan::whereHas('pinjaman', function($q) {
                $q->where('user_id', auth()->id())->whereIn('status', ['disetujui', 'pending']);
            })
            ->get()
            ->map(function($c) {
                return [
                    'id' => $c->id, // ID Cicilan
                    'pinjaman_id' => $c->pinjaman_id,
                    'title' => 'Cicilan Rp ' . number_format($c->jumlah,0,',','.'),
                    'start' => $c->jatuh_tempo,
                    'cicilan_status' => $c->status, // Status cicilan: belum_dibayar, lunas
                    'pinjaman_status' => $c->pinjaman->status, // Status pinjaman: pending, disetujui, ditolak
                    'cicilan_jumlah' => $c->jumlah,
                    'pinjaman_tujuan' => $c->pinjaman->tujuan,
                ];
            });

        return response()->json($events);
    }
    
    public function uploadBuktiPembayaran(Request $request, $id)
    {
        $cicilan = Cicilan::findOrFail($id);

        // Pastikan cicilan milik user yang login dan pinjaman sudah disetujui
        if ($cicilan->pinjaman->user_id !== auth()->id() || $cicilan->pinjaman->status !== 'disetujui') {
            return response()->json(['message' => 'Anda tidak berhak mengunggah bukti pembayaran untuk cicilan ini.'], 403);
        }

        // Pastikan status cicilan belum lunas
        if ($cicilan->status === 'lunas') {
            return response()->json(['message' => 'Cicilan ini sudah lunas.'], 422);
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti-cicilan', 'public');

        $cicilan->update([
            'bukti_pembayaran' => '/storage/' . $path,
            'status' => 'menunggu_verifikasi', // Status baru: menunggu verifikasi admin
        ]);

        // Notifikasi ke Admin
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'pesan' => "Bukti pembayaran cicilan #{$cicilan->id} untuk pinjaman #{$cicilan->pinjaman_id} telah diunggah. Mohon verifikasi.",
            ]);
        }

        return response()->json(['message' => 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.'], 200);
    }
}