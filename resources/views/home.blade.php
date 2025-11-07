@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!--Hero Section-->
<section class="hero-slideshow text-white text-center pt-0 pb-5">
    <div class="container">
        <h2 class="mb-3 ">Selamat Datang di Dividas</h2>
        <p class="lead">Layanan terpadu untuk mempermudah proses peminjaman dan transaksi Rekber secara Online dan efisien.</p>
    </div>
</section>

<!-- Main Content Section -->
<section class="main-content-section py-4 bg-white">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Jadwal Cicilan</h5>
            </div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>

    // Background slideshow tetap
    const heroSection = document.querySelector('.hero-slideshow');
    const images = [
        "images/foto2.png",
        "images/foto1.png",
    ];
    let index = 0;
    function changeBackground() {
        heroSection.style.backgroundImage = `url(${images[index]})`;
        index = (index + 1) % images.length;
    }
    changeBackground();
    setInterval(changeBackground, 4000);

    // Fungsi untuk memformat angka dengan titik
    function formatNumber(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Variabel global untuk calendar agar bisa diakses dari handle submit
    let calendar;

    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Modal dan elemennya (di dalam DOMContentLoaded agar elemen pasti ada)
        const uploadBuktiModalEl = document.getElementById('uploadBuktiModal');
        if (!uploadBuktiModalEl) {
            console.error('Modal #uploadBuktiModal tidak ditemukan.');
            return; // Hentikan eksekusi jika modal gak ada
        }
        const uploadBuktiModal = new bootstrap.Modal(uploadBuktiModalEl);
        const formUploadBukti = document.getElementById('formUploadBukti');
        const cicilanIdInput = document.getElementById('cicilan_id_bukti');
        const cicilanJumlahDisplay = document.getElementById('cicilan_jumlah_display');
        const cicilanJatuhTempoDisplay = document.getElementById('cicilan_jatuh_tempo_display');

        // Handle submit form upload bukti
        if (formUploadBukti) {
            formUploadBukti.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const cicilanId = cicilanIdInput.value;

                if (!cicilanId) {
                    alert('ID cicilan tidak valid.');
                    return;
                }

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
                        if (calendar) {
                            calendar.refetchEvents();
                        }
                    } else {
                        alert(data.message || 'Gagal mengunggah bukti pembayaran.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan koneksi saat mengunggah bukti pembayaran.');
                }
            });
        }

        // Inisialisasi kalender
        const calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                height: 650,
                locale: 'id',
                events: '/pinjem/calendar',
                eventDidMount: function(info) {
                    const cicilanStatus = info.event.extendedProps.cicilan_status;
                    const pinjamanStatus = info.event.extendedProps.pinjaman_status;

                    if (cicilanStatus === 'belum_dibayar') {
                        if (pinjamanStatus === 'pending') {
                            info.el.classList.add('status-pinjaman-pending');
                        } else if (pinjamanStatus === 'disetujui') {
                            info.el.classList.add('status-cicilan-belum-dibayar');
                        }
                    } else if (cicilanStatus === 'menunggu_verifikasi') {
                        info.el.classList.add('status-cicilan-menunggu-verifikasi');
                    } else if (cicilanStatus === 'lunas') {
                        info.el.classList.add('status-cicilan-lunas');
                    }
                },
                eventClick: function(info) {
                    const props = info.event.extendedProps;
                    const cicilanStatus = props.cicilan_status;
                    const pinjamanStatus = props.pinjaman_status;

                    // Ambil tanggal langsung dari objek event FullCalendar, ini sudah berupa objek Date yang valid
                    const eventStartDate = info.event.start;
                    if (!eventStartDate) {
                        console.error('Event start date is not available.');
                        return;
                    }

                    if (pinjamanStatus === 'disetujui' && (cicilanStatus === 'belum_dibayar' || cicilanStatus === 'menunggu_verifikasi')) {
                        cicilanIdInput.value = props.id;
                        cicilanJumlahDisplay.textContent = `Rp ${formatNumber(Math.round(props.cicilan_jumlah))}`;
                        
                        const jatuhTempo = new Date(eventStartDate); // Salin objek tanggal
                        const hariIni = new Date(); 
                        hariIni.setHours(0, 0, 0, 0);
                        jatuhTempo.setHours(0, 0, 0, 0);

                        const selisihHari = Math.round((jatuhTempo - hariIni) / (1000 * 60 * 60 * 24));
                        const formattedDate = jatuhTempo.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});

                        let statusText = '';
                        if (selisihHari < 0) {
                            statusText = `<strong class="text-danger">(Telat ${Math.abs(selisihHari)} hari)</strong>`;
                        } else if (selisihHari === 0) {
                            statusText = `<strong class="text-warning">(Hari Ini)</strong>`;
                        } else {
                            statusText = `<strong>(${selisihHari} hari lagi)</strong>`;
                        }

                        cicilanJatuhTempoDisplay.innerHTML = `${formattedDate} ${statusText}`;

                        uploadBuktiModal.show();
                    } else {
                        // Sama untuk alert: pake info.event.start
                        const formattedAlertDate = eventStartDate.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
                        alert(`Detail Cicilan:\nJumlah: Rp ${formatNumber(Math.round(props.cicilan_jumlah))}\nJatuh Tempo: ${formattedAlertDate}\nStatus Cicilan: ${cicilanStatus}\nStatus Pinjaman: ${pinjamanStatus}`);
                    }
                }
            });
            calendar.render();
        } else {
            console.error('Elemen #calendar tidak ditemukan.');
        }
    });
</script>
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
@push('styles')
<style>
.fc-event { font-size: 0.8em; } /* Ukuran font event */
/* Styles untuk kalender */
#calendar { min-height: 650px; } /* Pastikan ada min-height untuk kalender */
.fc-event { font-size: 0.8em; }
.fc-event.status-pinjaman-pending { background-color: #ffc107 !important; border-color: #ffc107 !important; color: #212529 !important; } /* Kuning untuk pending */
.fc-event.status-cicilan-belum-dibayar { background-color: #dc3545 !important; border-color: #dc3545 !important; } /* Merah untuk belum dibayar */
.fc-event.status-cicilan-menunggu-verifikasi { background-color: #fd7e14 !important; border-color: #fd7e14 !important; } /* Oranye untuk menunggu verifikasi */
.fc-event.status-cicilan-lunas { background-color: #198754 !important; border-color: #198754 !important; } /* Hijau untuk lunas */
</style>
@endpush