@extends('layouts.app')

@section('title', 'Panduan Penggunaan')

@section('content')
<!-- Helpdesk Content -->
<section class="helpdesk-section py-5 mt-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Panduan Penggunaan Dividas</h2>
    <div class="row g-4">
  
    <!-- FAQ Section -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-question-circle me-2"></i>Pertanyaan yang Sering Diajukan (FAQ)</h4>
          </div>
          <div class="card-body">
            <div class="accordion" id="faqAccordion">
              <!-- FAQ 1 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="faq1">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                    Bagaimana cara mengajukan pinjaman di Dividas?
                  </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Untuk mengajukan pinjaman, login ke akun Anda, klik "Ajukan Pinjaman", isi form dengan data yang valid, dan submit. Tim kami akan memverifikasi dalam 1-2 hari kerja.
                  </div>
                </div>
              </div>

              <!-- FAQ 2 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="faq2">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                    Apa yang harus dilakukan jika lupa membayar cicilan?
                  </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Segera lakukan pembayaran dan unggah bukti transfer. Sistem akan mencatat keterlambatan dan mungkin dikenakan denda sesuai ketentuan yang berlaku.
                  </div>
                </div>
              </div>

              <!-- FAQ 3 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="faq3">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                    Bagaimana sistem rekening bersama melindungi saya?
                  </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Rekening bersama berfungsi sebagai pihak ketiga yang netral. Dana akan ditahan sampai kedua belah pihak menyelesaikan kewajiban, memastikan transaksi aman untuk semua pihak.
                  </div>
                </div>
              </div>

              <!-- FAQ 4 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="faq4">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                    Berapa lama proses verifikasi pembayaran?
                  </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Proses verifikasi biasanya memakan waktu 1-3 jam di hari kerja. Jika lebih dari 24 jam, silakan hubungi customer service kami.
                  </div>
                </div>
              </div>

              <!-- FAQ 5 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="faq5">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                    Apakah ada biaya tambahan selain bunga pinjaman?
                  </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="faq5" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Selain bunga, mungkin ada biaya administrasi sekali di awal pinjaman. Tidak ada biaya tersembunyi lainnya. Semua biaya akan diinformasikan secara transparan sebelum Anda menyetujui pinjaman.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Support -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h4 class="card-title">Butuh Bantuan Lebih Lanjut?</h4>
            <p class="card-text">Tim support kami siap membantu Anda 24/7</p>
            <div class="row mt-4">
              <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center mb-3">
                  <i class="fas fa-phone-alt text-primary me-3 fa-lg"></i>
                  <div>
                    <h6 class="mb-1">Telepon</h6>
                    <p class="mb-0">+62 21 1234 5678</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center mb-3">
                  <i class="fas fa-envelope text-primary me-3 fa-lg"></i>
                  <div>
                    <h6 class="mb-1">Email</h6>
                    <p class="mb-0">support@dividas.com</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center mb-3">
                  <i class="fas fa-comments text-primary me-3 fa-lg"></i>
                  <div>
                    <h6 class="mb-1">Live Chat</h6>
                    <p class="mb-0">Tersedia 24/7</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
.helpdesk-section {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  min-height: 100vh;
}

.feature-icon {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  background: rgba(67, 97, 238, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem auto;
}

.card {
  border: none;
  border-radius: 15px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

.accordion-button {
  font-weight: 500;
  background-color: #f8f9fa;
}

.accordion-button:not(.collapsed) {
  background-color: #e7f1ff;
  color: var(--primary);
}

.btn-primary {
  background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
  border: none;
  border-radius: 25px;
  padding: 0.5rem 1.5rem;
  font-weight: 500;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
}
</style>
@endpush