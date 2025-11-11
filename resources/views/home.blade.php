@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!--Hero Section-->
<section class="hero-slideshow-modern text-white text-center">
    <div class="container">
        <div class="hero-content-modern">
            <h1 class="hero-title-modern">Solusi Peminjaman Digital Terpercaya</h1>
            <p class="hero-subtitle-modern">Layanan terpadu untuk mempermudah proses peminjaman dan transaksi Rekber secara Online dan efisien.</p>
            <div class="hero-buttons-modern">
                <a href="/pinjem/buat-pinjem" class="btn btn-primary-modern">Ajukan Pinjaman</a>
                <a href="/helpdesk" class="btn btn-outline-modern">Pelajari Lebih Lanjut</a>
            </div>
            <div class="hero-features-modern">
                <div class="feature-item-modern">
                    <div class="feature-icon-modern">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <span>Aman & Terpercaya</span>
                </div>
                <div class="feature-item-modern">
                    <div class="feature-icon-modern">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <span>Proses Cepat</span>
                </div>
                <div class="feature-item-modern">
                    <div class="feature-icon-modern">
                        <i class="fas fa-headset"></i>
                    </div>
                    <span>Bantuan 24/7</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section-modern">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card-modern">
                    <div class="stat-number-modern text-dark">50K+</div>
                    <div class="stat-label-modern">Pengguna Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card-modern">
                    <div class="stat-number-modern text-dark">Rp 200M+</div>
                    <div class="stat-label-modern">Total Peminjaman</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card-modern">
                    <div class="stat-number-modern text-dark">98%</div>
                    <div class="stat-label-modern">Kepuasan Pengguna</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card-modern">
                    <div class="stat-number-modern text-dark">24/7</div>
                    <div class="stat-label-modern">Layanan Support</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section-modern">
    <div class="container">
        <div class="section-title-modern">
            <h2>Layanan Kami</h2>
            <p>Kami menyediakan berbagai layanan finansial untuk memenuhi kebutuhan Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h4>Peminjaman Cepat</h4>
                    <p>Proses peminjaman yang mudah dan cepat dengan persyaratan yang sederhana. Dana cair dalam waktu singkat.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h4>Kelola Cicilan</h4>
                    <p>Pantau dan kelola jadwal cicilan Anda dengan mudah. Dapatkan notifikasi sebelum jatuh tempo.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Rekening Bersama</h4>
                    <p>Transaksi aman dengan sistem rekening bersama yang melindungi kedua belah pihak.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content Section -->
<section class="main-content-section py-4 bg-white">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Jadwal Cicilan</h5>
            </div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
:root {
    --primary: #4361ee;
    --primary-light: #4895ef;
    --secondary: #3f37c9;
    --success: #4cc9f0;
    --dark: #1d3557;
    --light: #f8f9fa;
    --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    --radius: 12px;
}

/* Modern Hero Section - FIXED HEIGHT */
.hero-slideshow-modern {
    position: relative;
    padding: 8rem 0 6rem;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transition: background-image 1.5s ease-in-out;
    overflow: hidden;
    min-height: 80vh;
    display: flex;
    align-items: center;
}

.hero-slideshow-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.85) 0%, rgba(63, 55, 201, 0.85) 100%);
    z-index: 1;
}

.hero-content-modern {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
}

.hero-title-modern {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.hero-subtitle-modern {
    font-size: 1.3rem;
    margin-bottom: 2.5rem;
    opacity: 0.95;
    line-height: 1.6;
}

.hero-buttons-modern {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.btn-primary-modern {
    background: var(--gradient);
    border: none;
    border-radius: 50px;
    padding: 1rem 2.5rem;
    font-weight: 600;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-block;
    text-align: center;
    font-size: 1.1rem;
    box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
    color: white;
}

.btn-outline-modern {
    background: transparent;
    border: 2px solid white;
    border-radius: 50px;
    padding: 1rem 2.5rem;
    font-weight: 600;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-block;
    text-align: center;
    font-size: 1.1rem;
}

.btn-outline-modern:hover {
    background: white;
    color: var(--primary);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
}

.hero-features-modern {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.feature-item-modern {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    color: rgba(255, 255, 255, 0.95);
    font-weight: 500;
    font-size: 1.1rem;
}

.feature-icon-modern {
    background: rgba(255, 255, 255, 0.2);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Stats Section */
.stats-section-modern {
    padding: 4rem 0;
    background: white;
}

.stat-card-modern {
    text-align: center;
    padding: 2rem 1.5rem;
    border-radius: var(--radius);
    transition: transform 0.3s;
    background: var(--light);
}

.stat-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow);
}

.stat-number-modern {
    font-size: 2.8rem;
    font-weight: 800;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.stat-label-modern {
    color: #6c757d;
    font-weight: 500;
    font-size: 1.1rem;
}

/* Services Section */
.services-section-modern {
    padding: 5rem 0;
    background: #f8f9fa;
}

.section-title-modern {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title-modern h2 {
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 1rem;
}

.section-title-modern p {
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
    font-size: 1.2rem;
}

.service-card-modern {
    background: white;
    border-radius: var(--radius);
    padding: 2.5rem 2rem;
    box-shadow: var(--shadow);
    height: 100%;
    transition: all 0.3s;
    border: 1px solid rgba(0, 0, 0, 0.05);
    text-align: center;
}

.service-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.service-icon-modern {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(67, 97, 238, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem auto;
    color: var(--primary);
    font-size: 2rem;
    transition: all 0.3s;
}

.service-card-modern:hover .service-icon-modern {
    background: var(--gradient);
    color: white;
    transform: scale(1.1);
}

.service-card-modern h4 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--dark);
    font-size: 1.4rem;
}

.service-card-modern p {
    color: #6c757d;
    line-height: 1.6;
    font-size: 1.1rem;
}

/* Calendar Styles (existing) */
.fc-event { font-size: 0.8em; }
#calendar { min-height: 650px; }
.fc-event { font-size: 0.8em; }
.fc-event.status-pinjaman-pending { background-color: #ffc107 !important; border-color: #ffc107 !important; color: #212529 !important; }
.fc-event.status-cicilan-belum-dibayar { background-color: #dc3545 !important; border-color: #dc3545 !important; }
.fc-event.status-cicilan-menunggu-verifikasi { background-color: #fd7e14 !important; border-color: #fd7e14 !important; }
.fc-event.status-cicilan-lunas { background-color: #198754 !important; border-color: #198754 !important; }

/* Responsive */
@media (max-width: 768px) {
    .hero-slideshow-modern {
        padding: 6rem 0 4rem;
        min-height: 70vh;
    }
    
    .hero-title-modern {
        font-size: 2.5rem;
    }
    
    .hero-subtitle-modern {
        font-size: 1.1rem;
    }
    
    .hero-features-modern {
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
    }
    
    .section-title-modern h2 {
        font-size: 2.2rem;
    }
    
    .hero-buttons-modern {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary-modern,
    .btn-outline-modern {
        width: 100%;
        max-width: 280px;
    }
    
    .feature-item-modern {
        font-size: 1rem;
    }
    
    .stat-number-modern {
        font-size: 2.2rem;
    }
}

@media (max-width: 576px) {
    .hero-title-modern {
        font-size: 2rem;
    }
    
    .hero-subtitle-modern {
        font-size: 1rem;
    }
    
    .service-card-modern {
        padding: 2rem 1.5rem;
    }
}
</style>
@endpush

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    // Background slideshow untuk hero modern
    const heroSectionModern = document.querySelector('.hero-slideshow-modern');
    const images = [
        "images/foto2.png",
        "images/foto1.png",
    ];
    let index = 0;
    function changeBackground() {
        heroSectionModern.style.backgroundImage = `url(${images[index]})`;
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