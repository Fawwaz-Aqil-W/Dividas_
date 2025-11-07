@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('styles')
<style>
    .notification {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-left: 5px solid #007bff;
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: .25rem;
    }
    .notification .icon {
        font-size: 1.5rem;
        margin-right: 1rem;
        color: #007bff;
    }
    .notification .message {
        margin-bottom: 0.5rem;
    }
    .notification .detail-link {
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Daftar Notifikasi</h3>

    <div class="notifikasi-container">
        @forelse($notifikasis as $notif)
            <div class="notification d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="icon"><i class="fas fa-bell"></i></div>
                    <div class="content">
                        <p class="message mb-1">{{ $notif->pesan }}</p>
                        <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div class="ms-3">
                    @php
                        $detailRoute = '#';
                        if (str_contains(strtolower($notif->pesan), 'cicilan')) {
                            $detailRoute = route('admin.cicilan.index');
                        } elseif (str_contains(strtolower($notif->pesan), 'rekber')) {
                            $detailRoute = route('admin.rekber.index');
                        }
                    @endphp
                    <a href="{{ $detailRoute }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>

                    @if(isset($notif->data_notif['sender_id']))
                    <button type="button" class="btn btn-sm btn-outline-info btn-reply-notif"
                            data-bs-toggle="modal" data-bs-target="#replyNotifModal"
                            data-notif-id="{{ $notif->id }}" data-notif-pesan="{{ $notif->pesan }}">Balas</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-info">Tidak ada notifikasi.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $notifikasis->links() }}
    </div>
</div>

<!-- Modal Balas Notifikasi (Sama seperti sebelumnya) -->
<div class="modal fade" id="replyNotifModal" tabindex="-1" aria-labelledby="replyNotifModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="replyNotifModalLabel">Balas Notifikasi Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formReplyNotif" method="POST">
                @csrf
                <div class="modal-body">
                    <p><strong>Notifikasi Asli:</strong> <span id="original_notif_pesan"></span></p>
                    <div class="mb-3">
                        <label for="pesan_balasan" class="form-label">Pesan Balasan Anda</label>
                        <textarea class="form-control" id="pesan_balasan" name="pesan_balasan" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Balasan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const replyNotifModal = document.getElementById('replyNotifModal');
    if(replyNotifModal) {
        replyNotifModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const notifId = button.getAttribute('data-notif-id');
            const notifPesan = button.getAttribute('data-notif-pesan');
            replyNotifModal.querySelector('#original_notif_pesan').textContent = notifPesan;
            replyNotifModal.querySelector('#formReplyNotif').action = `/admin/notifikasi/${notifId}/reply`;
        });
    }
});
</script>
@endpush