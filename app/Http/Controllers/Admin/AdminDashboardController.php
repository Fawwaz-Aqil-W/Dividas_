<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pinjem;
use App\Models\Rekber;
use App\Models\Cicilan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{

    public function index()
    {
        $data = [
            'total_pinjaman' => Pinjem::where('status', 'disetujui')->count(), // Hanya hitung pinjaman yang disetujui
            'total_rekber' => Rekber::count(),
            'total_user' => User::count(),
            'recent_peminjaman' => Pinjem::with(['user'])
                                      ->latest()
                                      ->take(10)
                                      ->get(),
            // gabungkan event pinjaman (status disetujui) dan jadwal cicilan (jatuh tempo)
            'calendar_events' => $this->buildCalendarEvents(),
        ];

        return view('admin.dashboard', $data);
    }

    private function buildCalendarEvents()
    {
        $events = [];

        // Ambil pinjaman yang relevan untuk admin (pending dan disetujui)
        $pinjams = Pinjem::whereIn('status', ['pending', 'disetujui'])->with('user')->get();
        foreach ($pinjams as $p) {
            $events[] = [
                'id'    => 'pinjaman-'.$p->id, // ID unik untuk event
                'title' => ($p->user->nama ?? 'User') . " - Rp " . number_format($p->jumlah,0,',','.'),
                'start' => $p->mulai,
                'end'   => $p->mulai,
                'extendedProps' => (array) $p->toArray(), // Kirim semua data pinjaman ke frontend
                'color' => $this->getStatusColor($p->status), // Warna berdasarkan status pinjaman
                'nama' => $p->user->nama ?? $p->user->name ?? '-',
                'status_pinjaman' => $p->status, // Status pinjaman
            ];
        }

        // event cicilan (jatuh tempo)
        // Untuk dashboard admin, kita fokus pada persetujuan pinjaman, bukan cicilan.
        // Jadi, data cicilan bisa di-skip agar tidak terlalu ramai.

        return collect($events);
    }

    private function getStatusColor($status)
    {
        return match($status) {
            'pending' => '#ffc107',
                'disetujui' => '#0d6efd', // Biru untuk disetujui
            'ditolak' => '#dc3545',
            'selesai' => '#3788d8',
            default => '#6c757d'
        };
    }

}