@extends('layouts.admin')

@section('title', 'Kelola Rekber')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Kelola Transaksi Rekber</h3>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Pembeli</th>
                            <th>Penjual</th>
                            <th>Jumlah</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th>Tgl Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $trx)
                        <tr>
                            <td>#{{ $trx->id }}</td>
                            <td>{{ $trx->pembeli->nama ?? '-' }}</td>
                            <td>{{ $trx->penjual->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->fee, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td>{{ $trx->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                @if($trx->status == 'bayar')
                                    <a href="{{ $trx->bukti_pembayaran }}" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                                    <button class="btn btn-sm btn-success verify-payment-btn" data-id="{{ $trx->id }}">Verifikasi Bayar</button>
                                @elseif($trx->status == 'diterima') {{-- Asumsi ada status ini --}}
                                    <button class="btn btn-sm btn-success release-funds-btn" data-id="{{ $trx->id }}">Lepaskan Dana</button>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>Tidak ada aksi</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada transaksi rekber.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    async function handleRekberAction(url, confirmMessage) {
        if (confirm(confirmMessage)) {
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                });
                if (response.ok) {
                    window.location.reload();
                } else {
                    const data = await response.json();
                    alert(data.message || 'Terjadi kesalahan.');
                }
            } catch (error) {
                alert('Terjadi kesalahan koneksi.');
            }
        }
    }

    document.querySelectorAll('.verify-payment-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const url = `/admin/rekber/${btn.dataset.id}/verify-payment`;
            handleRekberAction(url, 'Anda yakin ingin memverifikasi pembayaran ini?');
        });
    });

    document.querySelectorAll('.release-funds-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const url = `/admin/rekber/${btn.dataset.id}/release-funds`; // Anda perlu membuat route ini
            handleRekberAction(url, 'Anda yakin ingin melepaskan dana ke penjual?');
        });
    });
});
</script>
@endpush

