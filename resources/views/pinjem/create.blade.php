@extends('layouts.app')

@section('title', 'Pengajuan Pinjaman')
@section('header-subtitle', 'Form Pengajuan Pinjaman Uang')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header custom-header">
                    <h5 class="mb-0 fw-bold fs-4 text-center">Form Pengajuan Pinjaman</h5>
                </div>
                <div class="card-body">
                    <form id="form-peminjaman" method="POST" action="{{ route('pinjem.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Pinjaman</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                {{-- Input yang dilihat pengguna, untuk display --}}
                                <input type="text" class="form-control @error('jumlah') is-invalid @enderror"
                                    id="jumlah_display" required
                                    placeholder="Minimal Rp 1.000">
                                {{-- Input tersembunyi yang dikirim ke server --}}
                                <input type="hidden" id="jumlah" name="jumlah">
                            </div>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tenor_bulan" class="form-label">Tenor</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('tenor_bulan') is-invalid @enderror"
                                    id="tenor_bulan" name="tenor_bulan" required min="1"
                                    placeholder="Contoh: 12">
                                <span class="input-group-text">bulan</span>
                            </div>
                            @error('tenor_bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tujuan" class="form-label">Tujuan Pinjaman</label>
                            <textarea class="form-control @error('tujuan') is-invalid @enderror"
                                id="tujuan" name="tujuan" rows="3" required
                                placeholder="Jelaskan tujuan peminjaman..."></textarea>
                            @error('tujuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control @error('mulai') is-invalid @enderror"
                                id="mulai" name="mulai" required>
                            @error('mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fee Platform</label>
                            <input type="text" class="form-control" id="fee_display" readonly>
                            <small class="text-muted">
                                Fee: 5% untuk pinjaman > Rp 200.000, atau Rp 10.000 untuk pinjaman <= Rp 200.000
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estimasi Angsuran per Bulan</label>
                            <input type="text" class="form-control" id="angsuran_display" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Ajukan Pinjaman</button>
                    </form>

                    <div id="alert-message" class="alert mt-3 d-none"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">Jadwal Cicilan</h5>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-peminjaman');
    const alertBox = document.getElementById('alert-message');
    
    // Mengambil referensi ke kedua input jumlah
    const jumlahDisplayInput = document.getElementById('jumlah_display'); // Input yang terlihat
    const jumlahHiddenInput = document.getElementById('jumlah'); // Input tersembunyi
    const tenorInput = document.getElementById('tenor_bulan');

    // Fungsi untuk memformat angka dengan titik
    function formatNumber(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Hitung fee dan angsuran saat input berubah
    function hitungFeedanAngsuran() {
        const jumlah = parseFloat(jumlahHiddenInput.value) || 0;
        const tenor = parseInt(tenorInput.value) || 1;

        // Hitung fee
        const fee = jumlah > 200000 ? 10000+(jumlah * 0.05/tenor*3) : 10000;
        document.getElementById('fee_display').value = `Rp ${formatNumber(Math.round(fee))}`;

        // Hitung angsuran
        const angsuran = (jumlah + fee) / tenor;
        document.getElementById('angsuran_display').value = `Rp ${formatNumber(Math.round(angsuran))}`;
    }

    // Event listener untuk input yang terlihat
    jumlahDisplayInput.addEventListener('input', function(e) {
        // 1. Ambil nilai, hapus semua karakter non-angka
        let rawValue = e.target.value.replace(/[^0-9]/g, '');
        
        // 2. Simpan nilai angka murni ke input tersembunyi
        jumlahHiddenInput.value = rawValue;

        // 3. Format nilai yang terlihat dengan titik
        e.target.value = rawValue ? formatNumber(rawValue) : '';

        // 4. Panggil fungsi kalkulasi
        hitungFeedanAngsuran();
    });

    tenorInput.addEventListener('input', hitungFeedanAngsuran);

    // Initialize Calendar
    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        events: '/pinjem/calendar',
        height: 650,
        eventDidMount: function(info) { // Untuk pewarnaan
            const cicilanStatus = info.event.extendedProps.cicilan_status;
            const pinjamanStatus = info.event.extendedProps.pinjaman_status;

            if (cicilanStatus === 'belum_dibayar') {
                if (pinjamanStatus === 'pending') {
                    info.el.classList.add('status-pinjaman-pending');
                } else if (pinjamanStatus === 'disetujui') {
                    info.el.classList.add('status-cicilan-belum-dibayar'); // Merah untuk belum dibayar
                }
            } else if (cicilanStatus === 'menunggu_verifikasi') {
                info.el.classList.add('status-cicilan-menunggu-verifikasi'); // Oranye untuk menunggu verifikasi
            } else if (cicilanStatus === 'lunas') {
                info.el.classList.add('status-cicilan-lunas');
            }
        },
        eventClick: function(info) { // Untuk klik event
            const props = info.event.extendedProps;
            const cicilanStatus = props.cicilan_status;
            const pinjamanStatus = props.pinjaman_status;

            // Hanya izinkan upload bukti jika pinjaman disetujui dan cicilan belum dibayar/menunggu verifikasi
            if (pinjamanStatus === 'disetujui' && (cicilanStatus === 'belum_dibayar' || cicilanStatus === 'menunggu_verifikasi')) {
                cicilanIdInput.value = props.id; // Pastikan elemen modal ada di file ini
                cicilanJumlahDisplay.textContent = `Rp ${formatNumber(Math.round(props.cicilan_jumlah))}`;

                // Logika baru untuk menampilkan jatuh tempo
                const jatuhTempo = new Date(props.start.replace(' ', 'T')); // Fix parsing tanggal
                const hariIni = new Date();
                hariIni.setHours(0, 0, 0, 0);
                jatuhTempo.setHours(0, 0, 0, 0);

                const selisihHari = Math.round((jatuhTempo - hariIni) / (1000 * 60 * 60 * 24));

                if (selisihHari < 0) {
                    cicilanJatuhTempoDisplay.innerHTML = `${jatuhTempo.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})} <strong class="text-danger">(Telat ${Math.abs(selisihHari)} hari)</strong>`;
                } else if (selisihHari === 0) {
                    cicilanJatuhTempoDisplay.innerHTML = `${jatuhTempo.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})} <strong class="text-warning">(Hari Ini)</strong>`;
                } else {
                    cicilanJatuhTempoDisplay.innerHTML = `${jatuhTempo.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})} <strong>(${selisihHari} hari lagi)</strong>`;
                }

                uploadBuktiModal.show();
            } else {
                // Opsional: Tampilkan modal detail read-only untuk cicilan lain
                alert(`Detail Cicilan:\nJumlah: Rp ${formatNumber(Math.round(props.cicilan_jumlah))}\nJatuh Tempo: ${new Date(props.start).toLocaleDateString('id-ID', {
                    year: 'numeric', month: 'long', day: 'numeric'
                })}\nStatus Cicilan: ${cicilanStatus}\nStatus Pinjaman: ${pinjamanStatus}`);
            }
        }
    });
    calendar.render();

    // Handle form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: new URLSearchParams(formData)
        })
        .then(async response => {
            const data = await response.json();
            if (response.ok) {
                alertBox.classList.remove('alert-danger');
                alertBox.classList.add('alert-success');
                alertBox.textContent = data.message;
                form.reset();
                calendar.refetchEvents();
            } else {
                alertBox.classList.remove('alert-success');
                alertBox.classList.add('alert-danger');
                alertBox.textContent = data.message || 'Terjadi kesalahan';
            }
            alertBox.classList.remove('d-none');
        })
        .catch(error => {
            console.error('Error:', error);
            alertBox.classList.remove('d-none', 'alert-success');
            alertBox.classList.add('alert-danger');
            alertBox.textContent = 'Terjadi kesalahan saat menghubungi server';
        });
    });
});
</script>
<style>
/* Styles untuk kalender */
#calendar { min-height: 650px; }
.fc-event { font-size: 0.8em; }
.fc-event.status-pinjaman-pending { background-color: #ffc107 !important; border-color: #ffc107 !important; color: #212529 !important; } /* Kuning untuk pending */
.fc-event.status-cicilan-belum-dibayar { background-color: #dc3545 !important; border-color: #dc3545 !important; } /* Merah untuk belum dibayar */
.fc-event.status-cicilan-menunggu-verifikasi { background-color: #fd7e14 !important; border-color: #fd7e14 !important; } /* Oranye untuk menunggu verifikasi */
.fc-event.status-cicilan-lunas { background-color: #198754 !important; border-color: #198754 !important; } /* Hijau untuk lunas */
</style>
@endpush

<!-- Modal Upload Bukti Pembayaran -->
<div class="modal fade" id="uploadBuktiModal" tabindex="-1" aria-labelledby="uploadBuktiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadBuktiModalLabel">Unggah Bukti Pembayaran Cicilan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUploadBukti" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="cicilan_id_bukti" name="cicilan_id">
                    <p>Anda akan membayar cicilan sebesar: <strong><span id="cicilan_jumlah_display"></span></strong></p>
                    <p>Jatuh Tempo: <strong><span id="cicilan_jatuh_tempo_display"></span></strong></p>
                    <p class="alert alert-info">Silakan transfer ke rekening BCA: 1234567890 a.n. Dividas</p>
                    <div class="mb-3">
                        <label for="bukti_pembayaran_file" class="form-label">Pilih File Bukti Pembayaran</label>
                        <input class="form-control" type="file" id="bukti_pembayaran_file" name="bukti_pembayaran" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Unggah Bukti</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Inisialisasi modal dan form upload bukti
    const uploadBuktiModal = new bootstrap.Modal(document.getElementById('uploadBuktiModal'));
    const formUploadBukti = document.getElementById('formUploadBukti');
    const cicilanIdInput = document.getElementById('cicilan_id_bukti');
    const cicilanJumlahDisplay = document.getElementById('cicilan_jumlah_display');
    const cicilanJatuhTempoDisplay = document.getElementById('cicilan_jatuh_tempo_display');

    // Fungsi untuk memformat angka dengan titik
    function formatNumber(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Handle submit form upload bukti
    formUploadBukti.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const cicilanId = cicilanIdInput.value;

        try {
            const response = await fetch(`/pinjem/cicilan/${cicilanId}/upload-bukti`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await response.json();
            if (response.ok) {
                alert(data.message);
                uploadBuktiModal.hide();
                calendar.refetchEvents(); // Refresh kalender
            } else {
                alert(data.message || 'Gagal mengunggah bukti pembayaran.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan koneksi saat mengunggah bukti pembayaran.');
        }
    });
</script>
@endpush