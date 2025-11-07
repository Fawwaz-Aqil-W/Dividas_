@extends('layouts.admin')

@section('title', 'Dashboard')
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
<h2 class="mb-4">Ringkasan</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background: linear-gradient(to right, #00c6ff, #0072ff);">
            <div class="card-body">
                <h5 class="card-title">Total Pinjaman</h5>
                <p class="card-text fs-3">{{ $total_peminjaman ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background: linear-gradient(to right, #ff5858, #f857a6);">
            <div class="card-body">
                <h5 class="card-title">Total User</h5>
                <p class="card-text fs-3">{{ $total_user ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background: linear-gradient(to right, #56ab2f, #a8e063);">
            <div class="card-body">
                <h5 class="card-title">Transaksi Rekber</h5>
                <p class="card-text fs-3">{{ $total_rekber ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<hr>
<h4>Kalender Peminjaman</h4>
<div id='calendar' class="bg-white p-3 rounded shadow-sm mb-4"></div>

<hr>
<h4>Peminjaman Terbaru</h4>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nama Peminjam</th>
                <th>Jumlah</th>
                <th>Tenor</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Alasan Ditolak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recent_peminjaman as $pinjam)
            <tr>
                <td>{{ $pinjam->user->nama ?? '-' }}</td>
                <td>Rp {{ number_format($pinjam->jumlah, 0, ',', '.') }}</td>
                <td>{{ $pinjam->tenor_bulan }} bulan</td>
                <td>{{ $pinjam->tujuan }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($pinjam->created_at)->translatedFormat('d F Y H:i') }}
                </td>
                <td>
                    <span class="badge bg-{{ $pinjam->status_color }}">
                        {{ $pinjam->status }}
                    </span>
                </td>
                <td>
                    {{ $pinjam->alasan_ditolak ?? '-' }}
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
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Detail Event Kalender -->
<div class="modal fade" id="eventDetailModal" tabindex="-1" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventDetailModalLabel">Detail Pengajuan Pinjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nama Peminjam:</strong> <span id="modal-nama"></span></p>
                <p><strong>Jumlah:</strong> <span id="modal-jumlah"></span></p>
                <p><strong>Tenor:</strong> <span id="modal-tenor"></span></p>
                <p><strong>Tujuan:</strong> <span id="modal-tujuan"></span></p>
                <p><strong>Status:</strong> <span id="modal-status"></span></p>
                <hr>
                <div id="modal-actions">
                    <!-- Tombol Aksi akan di-generate oleh JS -->
                </div>
                <hr>
                <div id="modal-pesan" class="mt-3">
                    <h6>Kirim Pesan / Notifikasi</h6>
                    <textarea id="modal-pesan-text" class="form-control" rows="3" placeholder="Tulis pesan ke pengguna..."></textarea>
                    <button id="modal-kirim-pesan-btn" class="btn btn-primary btn-sm mt-2">Kirim Pesan</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const eventModal = new bootstrap.Modal(document.getElementById('eventDetailModal'));
    let selectedEventId = null;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        locale: 'id',
        height: 600,
        events: @json($calendar_events), // Mengambil data dari controller
        eventClick: function(info) {
            const props = info.event.extendedProps;
            const pinjamanId = props.id;
            selectedEventId = pinjamanId; // Simpan ID pinjaman

            document.getElementById('modal-nama').textContent = props.user.nama;
            document.getElementById('modal-jumlah').textContent = `Rp ${Number(props.jumlah).toLocaleString('id-ID')}`;
            document.getElementById('modal-tenor').textContent = `${props.tenor_bulan} bulan`;
            document.getElementById('modal-tujuan').textContent = props.tujuan;
            document.getElementById('modal-status').innerHTML = `<span class="badge bg-${props.status_color}">${props.status}</span>`;

            const actionsDiv = document.getElementById('modal-actions');
            actionsDiv.innerHTML = ''; // Kosongkan aksi sebelumnya

            if (props.status === 'pending') {
                actionsDiv.innerHTML = `
                    <button class="btn btn-success btn-sm approve-btn" data-id="${pinjamanId}">Setujui</button>
                    <button class="btn btn-danger btn-sm reject-btn" data-id="${pinjamanId}">Tolak</button>
                `;
            } else {
                actionsDiv.innerHTML = `
                    <button class="btn btn-warning btn-sm cancel-btn" data-id="${pinjamanId}">Batalkan (Kembali ke Pending)</button>
                `;
            }

            // Re-attach event listeners untuk tombol di modal
            attachActionListeners();
            eventModal.show();
        }
    });
    calendar.render();

    // Fungsi untuk menangani aksi (approve, reject, dll)
    async function handleAction(url, options = {}) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                ...options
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

    // Fungsi untuk memasang event listener pada tombol aksi
    function attachActionListeners() {
        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.onclick = () => {
                if (confirm('Anda yakin ingin menyetujui pinjaman ini?')) {
                    handleAction(`/admin/peminjaman/${btn.dataset.id}/approve`);
                }
            };
        });

        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.onclick = () => {
                const reason = prompt('Masukkan alasan penolakan:');
                if (reason) {
                    handleAction(`/admin/peminjaman/${btn.dataset.id}/reject`, { body: JSON.stringify({ reason }) });
                }
            };
        });

        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.onclick = () => {
                if (confirm('Anda yakin ingin mengembalikan status pinjaman ini ke "pending"?')) {
                    handleAction(`/admin/peminjaman/${btn.dataset.id}/cancel`);
                }
            };
        });
    }

    // Pasang listener untuk tombol di tabel utama
    attachActionListeners();

    // Pasang listener untuk tombol kirim pesan di modal
    document.getElementById('modal-kirim-pesan-btn').addEventListener('click', function() {
        const pesan = document.getElementById('modal-pesan-text').value;
        if (!pesan) {
            alert('Pesan tidak boleh kosong.');
            return;
        }
        // Panggil handleAction untuk mengirim pesan
        handleAction(`/admin/peminjaman/${selectedEventId}/send-message`, { body: JSON.stringify({ pesan: pesan }) });
    });
});
</script>

@endsection