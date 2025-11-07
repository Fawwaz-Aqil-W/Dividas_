<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rekber;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminRekberController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi rekber.
     */
    public function index()
    {
        $transaksis = Rekber::with(['pembeli', 'penjual'])->orderBy('created_at', 'desc')->get();
        return view('admin.rekber.index', compact('transaksis'));
    }

    /**
     * Memverifikasi pembayaran dari pembeli.
     */
    public function verifyPayment($id)
    {
        $rekber = Rekber::findOrFail($id);
        if ($rekber->status !== 'bayar') {
            return response()->json(['message' => 'Status transaksi tidak valid untuk aksi ini.'], 422);
        }

        $rekber->update(['status' => 'kirim']);

        // Notifikasi ke Penjual untuk mengirim barang
        Notifikasi::create([
            'user_id' => $rekber->penjual_id,
            'pesan' => "Pembayaran untuk transaksi #{$rekber->id} telah diverifikasi. Silakan kirim barang ke pembeli.",
        ]);

        return response()->json(['message' => 'Pembayaran berhasil diverifikasi.']);
    }

    /**
     * Melepaskan dana ke penjual setelah pembeli konfirmasi.
     */
    public function releaseFunds($id)
    {
        $rekber = Rekber::findOrFail($id);
        // Asumsi ada status 'diterima' setelah pembeli konfirmasi
        if ($rekber->status !== 'diterima') {
            return response()->json(['message' => 'Pembeli belum mengonfirmasi penerimaan barang.'], 422);
        }

        $rekber->update([
            'status' => 'selesai',
            'selesai_pada' => now(),
        ]);

        // Notifikasi ke Penjual bahwa dana telah dilepaskan
        Notifikasi::create([
            'user_id' => $rekber->penjual_id,
            'pesan' => "Dana untuk transaksi #{$rekber->id} telah dilepaskan ke rekening Anda.",
        ]);

        // Notifikasi ke Pembeli bahwa transaksi selesai
        Notifikasi::create([
            'user_id' => $rekber->pembeli_id,
            'pesan' => "Transaksi #{$rekber->id} telah selesai. Terima kasih telah menggunakan layanan kami.",
        ]);

        return response()->json(['message' => 'Dana berhasil dilepaskan ke penjual.']);
    }

    /**
     * Mengirim notifikasi ke pembeli atau penjual.
     */
    public function sendNotification(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pesan' => 'required|string|max:1000',
        ]);

        $rekber = Rekber::findOrFail($id);

        Notifikasi::create([
            'user_id' => $request->user_id,
            'sender_id' => auth()->id(),
            'pesan' => "Pesan dari Admin terkait transaksi Rekber #{$rekber->id}: " . $request->pesan,
        ]);

        return response()->json(['message' => 'Notifikasi berhasil dikirim.']);
    }
}
