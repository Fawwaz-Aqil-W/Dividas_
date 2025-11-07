@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<!-- Notifikasi Section -->
<section id="notifikasi" class="notifications-section py-3">
    <div class="container notification-container">
        @if($notifikasi->count() > 0)
            <a href="#notifikasi" class="position-relative d-inline-block mb-2" id="notif-badge">
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">{{ $notifikasi->count() }}</span>
            </a>
        @endif
        @foreach($notifikasi as $notif)
            <div class="notification d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2a2 2 0 00-2 2v1.268A7.002 7.002 0 005 12v5l-1.447 2.894A1 1 0 004.447 22h15.106a1 1 0 00.894-1.447L19 17v-5a7.002 7.002 0 00-5-6.732V4a2 2 0 00-2-2zM12 24a2 2 0 002-2H10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="content">
                        <p class="title">Notifikasi</p>
                        <p class="message">{{ $notif->pesan }}</p>
                        <a href="{{ route('pinjem.status') }}" class="detail-link">Lihat Detail &#8250;</a>
                    </div>
                </div>
                <form action="{{ route('notifikasi.destroy', $notif->id) }}" method="POST" class="ms-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Notifikasi">&times;</button>
                    <button type="button" class="btn btn-sm btn-outline-info ms-2 btn-reply-notif"
                            data-bs-toggle="modal" data-bs-target="#replyNotifModal"
                            data-notif-id="{{ $notif->id }}" data-notif-pesan="{{ $notif->pesan }}">Balas</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

<!-- Profile Section -->
<section class="profile-section py-5">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header custom-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Informasi Profil</h4>
                <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-pencil-alt"></i> Edit Profil
                </a>
            </div>
            <div class="card-body">
                <!-- Profil Details -->
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>Nama:</strong> {{ Auth::user()->nama }}</li>
                    <li class="list-group-item"><strong>NIK:</strong> {{ Auth::user()->nik }}</li>
                    <li class="list-group-item"><strong>Email:</strong> {{ Auth::user()->email }}</li>
                    <li class="list-group-item"><strong>No. HP:</strong> {{ Auth::user()->no_hp }}</li>
                    <li class="list-group-item"><strong>Pekerjaan:</strong> {{ Auth::user()->Pekerjaan ?? '-' }}</li>
                    <li class="list-group-item"><strong>Rekening:</strong> {{ Auth::user()->rekening ? Auth::user()->nama_bank . ' - ' . Auth::user()->rekening : '-' }}</li>
                </ul>
                <!-- Profile Picture -->
                <div class="text-center mb-4">
                    <img src="{{ Auth::user()->foto_url ?? asset('img/default-profile.png') }}" alt="Foto Profil" class="rounded-circle" width="120" height="120">
                    <form action="{{ route('profile.updateFoto') }}" method="POST" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        <input type="file" name="foto" accept="image/*" class="form-control mb-2" style="max-width:200px;display:inline-block;">
                        <button type="submit" class="btn btn-primary btn-sm">Ubah Foto</button>
                    </form>
                </div>
                <!-- Logout Button -->
                <div class="text-center mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Balas Notifikasi -->
<div class="modal fade" id="replyNotifModal" tabindex="-1" aria-labelledby="replyNotifModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="replyNotifModalLabel">Balas Notifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formReplyNotif" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="original_notif_id" name="original_notif_id">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const replyNotifModal = document.getElementById('replyNotifModal');
    replyNotifModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Button that triggered the modal
        const notifId = button.getAttribute('data-notif-id');
        const notifPesan = button.getAttribute('data-notif-pesan');

        const modalTitle = replyNotifModal.querySelector('.modal-title');
        const originalNotifIdInput = replyNotifModal.querySelector('#original_notif_id');
        const originalNotifPesanSpan = replyNotifModal.querySelector('#original_notif_pesan');
        const formReplyNotif = replyNotifModal.querySelector('#formReplyNotif');

        originalNotifIdInput.value = notifId;
        originalNotifPesanSpan.textContent = notifPesan;
        formReplyNotif.action = `/profile/notifikasi/${notifId}/reply`; // Set form action dynamically
    });
});
</script>
@endpush
@endsection