<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Cicilan;
use App\Http\Controllers\Controller;
use App\Models\Pinjem;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class AdminPeminjamanController extends Controller
{

    public function index()
    {
        $peminjaman = Pinjem::with(['user'])->orderBy('created_at', 'desc')->get();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function cancel($id)
    {
        try {
            $peminjaman = Pinjem::findOrFail($id);

            $peminjaman->update([
                'status' => 'pending',
                'disetujui_pada' => null,
                'disetujui_oleh' => null,
                'ditolak_pada' => null,
                'ditolak_oleh' => null,
                'alasan_ditolak' => null,
            ]);

            return response()->json([
                'message' => 'Status pinjaman berhasil dibatalkan ke pending'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approve($id)
    {
        try {
            $peminjaman = Pinjem::findOrFail($id);

            if ($peminjaman->status !== 'pending') {
                return response()->json([
                    'message' => 'Pinjaman sudah diproses'
                ], 422);
            }

            $peminjaman->update([
                'status'         => 'disetujui',
                'disetujui_pada' => now(),
                'disetujui_oleh' => auth()->id()
            ]);

            // Hapus cicilan lama yang dibuat saat pengajuan
            $peminjaman->cicilan()->delete();

            // Buat ulang jadwal cicilan berdasarkan tanggal persetujuan
            $tanggalMulaiCicilan = Carbon::parse($peminjaman->disetujui_pada);
            $tenor = $peminjaman->tenor_bulan;
            $angsuran = $peminjaman->angsuran_bulanan;

            for ($i = 1; $i <= $tenor; $i++) {
                Cicilan::create([
                    'pinjaman_id' => $peminjaman->id,
                    'jumlah' => $angsuran,
                    'jatuh_tempo' => $tanggalMulaiCicilan->copy()->addMonths($i),
                    'status' => 'belum_dibayar'
                ]);
            }

            // Buat notifikasi ke peminjam
            Notifikasi::create([
                'user_id' => $peminjaman->user_id,
                'pesan' => "Pinjaman sebesar Rp " . number_format($peminjaman->jumlah,0,',','.') . " telah disetujui.",
            ]);

            return response()->json([
                'message' => 'Pinjaman berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $peminjaman = Pinjem::findOrFail($id);

            if ($peminjaman->status !== 'pending') {
                return response()->json([
                    'message' => 'Pinjaman sudah diproses'
                ], 422);
            }

            $peminjaman->update([
                'status' => 'ditolak',
                'ditolak_pada' => now('Asia/Jakarta'),
                'ditolak_oleh' => auth()->id(),
                'alasan_ditolak' => $request->input('reason')
            ]);

            // Buat notifikasi ke peminjam
            Notifikasi::create([
                'user_id' => $peminjaman->user_id,
                'pesan' => "Pinjaman sebesar Rp " . number_format($peminjaman->jumlah,0,',','.') . " ditolak.",
            ]);

            return response()->json([
                'message' => 'Pinjaman berhasil ditolak'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengirim pesan/notifikasi ke pengguna terkait pinjaman.
     */
    public function sendMessage(Request $request, $id)
    {
        $pinjaman = Pinjem::findOrFail($id);
        $request->validate(['pesan' => 'required|string|max:1000']);

        Notifikasi::create([
            'user_id' => $pinjaman->user_id,
            'pesan' => $request->pesan,
            'is_read' => false,
        ]);

        return response()->json(['message' => 'Pesan berhasil dikirim ke pengguna.']);
    }

}