<?php


namespace App\Http\Controllers;

use App\Models\Rekber;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class RekberController extends Controller
{
    /**
     * Menampilkan daftar transaksi rekber yang melibatkan user.
     */
    public function index()
    {
        $userId = auth()->id();
        $transaksis = Rekber::where('pembeli_id', $userId)
                            ->orWhere('penjual_id', $userId)
                            ->with(['pembeli', 'penjual'])
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('rekber.index', compact('transaksis'));
    }

    /**
     * Menampilkan form untuk membuat transaksi rekber baru.
     */
    public function create()
    {
        return view('rekber.create');
    }

    /**
     * Menyimpan transaksi rekber baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'penjual_email' => 'required|email|exists:users,email',
            'deskripsi_barang' => 'required|string|max:1000',
            'jumlah' => 'required|numeric|min:1000',
        ]);

        $penjual = User::where('email', $validated['penjual_email'])->firstOrFail();

        // Hitung fee berdasarkan jumlah transaksi
        $jumlah = $validated['jumlah'];
        $fee = 0;
        if ($jumlah < 200000) {
            $fee = 10000;
        } elseif ($jumlah < 1000000) {
            $fee = 25000;
        } else {
            $fee = round($jumlah * 0.04, 2);
        }

        Rekber::create([
            'pembeli_id' => auth()->id(),
            'penjual_id' => $penjual->id,
            'deskripsi_barang' => $validated['deskripsi_barang'],
            'jumlah' => $validated['jumlah'],
            'fee' => $fee,
            'status' => 'pending', // Status awal saat transaksi dibuat
        ]);

        return redirect()->route('rekber.index')->with('success', 'Transaksi Rekber berhasil dibuat. Silakan lakukan pembayaran.');
    }

    /**
     * Menampilkan detail transaksi rekber.
     */
    public function show($id)
    {
        $userId = auth()->id();
        $transaksi = Rekber::with(['pembeli', 'penjual'])
                            ->where('id', $id)
                            ->where(function ($query) use ($userId) {
                                $query->where('pembeli_id', $userId)
                                      ->orWhere('penjual_id', $userId);
                            })
                            ->firstOrFail();

        return view('rekber.show', compact('transaksi'));
    }

    public function buyerConfirmPayment(Request $request, $id)
    {
        $rekber = Rekber::where('id', $id)->where('pembeli_id', auth()->id())->firstOrFail();
        $request->validate(['bukti_pembayaran' => 'required|image|max:4096']);
        $path = $request->file('bukti_pembayaran')->store('rekber/bukti', 'public');
        $rekber->bukti_pembayaran = '/storage/' . $path;
        $rekber->status = 'bayar';
        $rekber->save();

        // notifikasi ke admin
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'jenis' => 'rekber',
                'pesan' => "Pembeli mengirim bukti pembayaran untuk transaksi #{$rekber->id}.",
                'data_notif' => ['rekber_id' => $rekber->id, 'sender_id' => auth()->id()],
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Bukti pembayaran dikirim. Menunggu verifikasi admin.');
    }

    public function sellerConfirmDelivery(Request $request, $id)
    {
        $rekber = Rekber::where('id', $id)->where('penjual_id', auth()->id())->firstOrFail();
        $request->validate(['bukti_pengiriman' => 'required|image|max:4096']);
        $path = $request->file('bukti_pengiriman')->store('rekber/kirim', 'public');
        $rekber->bukti_pengiriman = '/storage/' . $path;
        $rekber->status = 'kirim';
        $rekber->save();

        // notifikasi ke admin
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'jenis' => 'rekber',
                'pesan' => "Penjual mengirim bukti pengiriman untuk transaksi #{$rekber->id}.",
                'data_notif' => ['rekber_id' => $rekber->id, 'sender_id' => auth()->id()],
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Bukti pengiriman dikirim. Menunggu konfirmasi pembeli.');
    }

    // method baru: kirim pesan/permintaan bantuan ke semua admin
    public function notifyAdmin(Request $request, $id)
    {
        $rekber = Rekber::findOrFail($id);
        $request->validate(['pesan' => 'required|string|max:1000']);

        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'jenis' => 'rekber_report',
                'pesan' => $request->pesan,
                'data_notif' => ['rekber_id' => $rekber->id, 'sender_id' => auth()->id()],
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Pesan terkirim ke admin.');
    }

}