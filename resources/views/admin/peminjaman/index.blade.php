@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Daftar Peminjaman</h2>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pemohon</th>
                            <th>Jumlah</th>
                            <th>Fee</th>
                            <th>Tenor</th>
                            <th>Tujuan</th>
                            <th>Total Dibayar</th>
                            <th>Tgl Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $index => $pinjam)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pinjam->user->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($pinjam->jumlah, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pinjam->fee, 0, ',', '.') }}</td>
                            <td>{{ $pinjam->tenor_bulan }} bulan</td>
                            <td>{{ $pinjam->tujuan }}</td>
                            <td>
                                Rp {{ number_format($pinjam->cicilan->where('status', 'lunas')->sum('jumlah'), 0, ',', '.') }}
                                /
                                Rp {{ number_format($pinjam->jumlah + $pinjam->fee, 0, ',', '.') }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($pinjam->created_at)->translatedFormat('d F Y H:i') }}</td>
                            <td>
                                <span class="badge bg-{{ $pinjam->status_color ?? 'secondary' }}">
                                    {{ $pinjam->status }}
                                </span>
                            </td>
                            <td>
                                @if($pinjam->status == 'pending')
                                    <button class="btn btn-success btn-sm approve-btn" data-id="{{ $pinjam->id }}">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                    <button class="btn btn-danger btn-sm reject-btn" data-id="{{ $pinjam->id }}">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                                    <button class="btn btn-warning btn-sm cancel-btn" data-id="{{ $pinjam->id }}">
                                        <i class="fas fa-undo"></i> Batalkan
                                    </button>
                                    @if($pinjam->status == 'disetujui' || $pinjam->status == 'selesai')
                                        <a href="{{ route('pinjem.bukti', $pinjam->id) }}" target="_blank" class="btn btn-info btn-sm" title="Lihat Bukti PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @endif
                                @endif
                                <button class="btn btn-primary btn-sm send-message-btn" data-id="{{ $pinjam->id }}" title="Kirim Pesan">
                                    <i class="fas fa-comment-dots"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Approve
    document.querySelectorAll('.approve-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            if (confirm('Yakin ingin menyetujui peminjaman ini?')) {
                const id = this.dataset.id;
                try {
                    const response = await fetch(`/admin/peminjaman/${id}/approve`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        alert(data.message || 'Gagal menyetujui peminjaman');
                    }
                } catch (error) {
                    alert('Terjadi kesalahan saat menyetujui');
                }
            }
        });
    });

    // Reject
    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const reason = prompt('Alasan penolakan:');
            if (reason) {
                const id = this.dataset.id;
                try {
                    const response = await fetch(`/admin/peminjaman/${id}/reject`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ reason: reason })
                    });
                    const data = await response.json();
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        alert(data.message || 'Gagal menolak peminjaman');
                    }
                } catch (error) {
                    alert('Terjadi kesalahan saat menolak');
                }
            }
        });
    });

    // Cancel (batalkan ke pending)
    document.querySelectorAll('.cancel-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            if (confirm('Yakin ingin membatalkan status peminjaman ini menjadi pending?')) {
                const id = this.dataset.id;
                try {
                    const response = await fetch(`/admin/peminjaman/${id}/cancel`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                    });
                    if (response.ok) window.location.reload();
                    else alert('Gagal membatalkan peminjaman');
                } catch (error) { alert('Terjadi kesalahan saat membatalkan'); }
            }
        });
    });

    // Kirim Pesan
    document.querySelectorAll('.send-message-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const pesan = prompt('Masukkan pesan yang ingin dikirim ke pengguna:');
            if (pesan) {
                const id = this.dataset.id;
                try {
                    const response = await fetch(`/admin/peminjaman/${id}/send-message`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: JSON.stringify({ pesan: pesan })
                    });
                    if (response.ok) alert('Pesan berhasil dikirim.');
                    else alert('Gagal mengirim pesan.');
                } catch (error) { alert('Terjadi kesalahan koneksi.'); }
            }
        });
    });
});
</script>
@endsection