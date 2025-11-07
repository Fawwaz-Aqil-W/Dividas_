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
                                <button class="btn btn-sm btn-info send-notif-btn" data-bs-toggle="modal" data-bs-target="#sendNotifModal"
                                    data-trx-id="{{ $trx->id }}" data-pembeli-id="{{ $trx->pembeli_id }}" data-penjual-id="{{ $trx->penjual_id }}">
                                    <i class="fas fa-comment-dots"></i> Kirim Notif</button>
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

<!-- Modal Kirim Notifikasi -->
<div class="modal fade" id="sendNotifModal" tabindex="-1" aria-labelledby="sendNotifModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sendNotifModalLabel">Kirim Notifikasi Rekber</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formSendNotif">
                <div class="modal-body">
                    <input type="hidden" id="notif_trx_id">
                    <div class="mb-3">
                        <label for="notif_user_id" class="form-label">Kirim Ke</label>
                        <select id="notif_user_id" class="form-select" required>
                            {{-- Options will be added by JS --}}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notif_pesan" class="form-label">Pesan</label>
                        <textarea id="notif_pesan" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
            const url = `/admin/rekber/${btn.dataset.id}/release-funds`;
            handleRekberAction(url, 'Anda yakin ingin melepaskan dana ke penjual?');
        });
    });

    // Logic untuk modal kirim notifikasi
    const sendNotifModal = document.getElementById('sendNotifModal');
    sendNotifModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const trxId = button.dataset.trxId;
        const pembeliId = button.dataset.pembeliId;
        const penjualId = button.dataset.penjualId;

        document.getElementById('notif_trx_id').value = trxId;
        const userSelect = document.getElementById('notif_user_id');
        userSelect.innerHTML = `
            <option value="${pembeliId}">Pembeli</option>
            <option value="${penjualId}">Penjual</option>
        `;
    });

    document.getElementById('formSendNotif').addEventListener('submit', function(e) {
        e.preventDefault();
        const trxId = document.getElementById('notif_trx_id').value;
        const userId = document.getElementById('notif_user_id').value;
        const pesan = document.getElementById('notif_pesan').value;
        const url = `/admin/rekber/${trxId}/send-notification`;

        async function sendNotif() {
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ user_id: userId, pesan: pesan })
                });
                const data = await response.json();
                alert(data.message);
                if(response.ok) bootstrap.Modal.getInstance(sendNotifModal).hide();
            } catch (error) { alert('Terjadi kesalahan koneksi.'); }
        }
        sendNotif();
    });
});
</script>
@endpush
