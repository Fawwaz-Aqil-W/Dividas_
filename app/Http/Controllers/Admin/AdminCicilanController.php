<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cicilan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class AdminCicilanController extends Controller
{
    /**
     * Menampilkan halaman kelola cicilan.
     */
    public function index(Request $request)
    {
        $query = Cicilan::with(['pinjaman.user']);

        // Filter berdasarkan nama peminjam
        if ($request->filled('peminjam')) {
            $query->whereHas('pinjaman.user', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->peminjam . '%');
            });
        }

        // Filter berdasarkan ID Pinjaman
        if ($request->filled('pinjaman_id')) {
            $query->where('pinjaman_id', $request->pinjaman_id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cicilans = $query->orderByRaw("FIELD(status, 'menunggu_verifikasi', 'belum_dibayar', 'lunas')")
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        return view('admin.cicilan.index', compact('cicilans'));
    }

    /**
     * Menyetujui pembayaran cicilan.
     */
    public function approve($id)
    {
        $cicilan = Cicilan::findOrFail($id);

        if ($cicilan->status !== 'menunggu_verifikasi') {
            return response()->json(['message' => 'Cicilan tidak dalam status menunggu verifikasi.'], 422);
        }

        $cicilan->update(['status' => 'lunas', 'dibayar_pada' => now()]);

        // Cek jika semua cicilan untuk pinjaman ini sudah lunas
        $pinjaman = $cicilan->pinjaman;
        if ($pinjaman->cicilan()->where('status', '!=', 'lunas')->count() == 0) {
            $pinjaman->update(['status' => 'selesai']);
        }

        // Kirim notifikasi ke pengguna
        Notifikasi::create([
            'user_id' => $pinjaman->user_id,
            'pesan' => "Pembayaran cicilan Anda sebesar Rp " . number_format($cicilan->jumlah, 0, ',', '.') . " telah diverifikasi.",
        ]);

        return response()->json(['message' => 'Pembayaran cicilan berhasil disetujui.']);
    }

    /**
     * Menolak pembayaran cicilan.
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string|max:255']);

        $cicilan = Cicilan::findOrFail($id);

        if ($cicilan->status !== 'menunggu_verifikasi') {
            return response()->json(['message' => 'Cicilan tidak dalam status menunggu verifikasi.'], 422);
        }

        // Kembalikan status ke 'belum_dibayar' dan hapus bukti pembayaran
        $cicilan->update([
            'status' => 'belum_dibayar',
            'bukti_pembayaran' => null, // Opsional: hapus bukti agar user upload ulang
        ]);

        // Kirim notifikasi ke pengguna
        Notifikasi::create([
            'user_id' => $cicilan->pinjaman->user_id,
            'pesan' => "Pembayaran cicilan Anda ditolak. Alasan: " . $request->reason,
        ]);

        return response()->json(['message' => 'Pembayaran cicilan berhasil ditolak.']);
    }
}