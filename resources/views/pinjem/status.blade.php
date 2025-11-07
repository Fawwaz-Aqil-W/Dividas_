<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pinjaman - Dividas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<header class="header text-white text-center py-3">
    <div class="container">
        <h1 class="header-title mb-0">Dividas</h1>
        <p class="header-subtitle">Sistem Monitoring peminjaman dan Rekber</p>
    </div>
</header>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-navbar">
            </div>
        </a>
        <span class="brand-text">Dividas</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            @include('layouts.navigation')
        </div>
    </div>
</nav>

<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-12 d-flex justify-content-center">
            <div class="card shadow-sm w-100" style="max-width:1300px;">
                <div class="card-header custom-header">
                    <h4>Status Pinjaman</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>ID</th>
                                    <th>Item / Keterangan</th>
                                    <th>Jumlah</th>
                                    <th>Fee</th>
                                    <th>Tenor / Angsuran</th>
                                    <th>Total Dibayar</th>
                                    <th>Mulai</th>
                                    <th>Status</th>
                                    <th>Alasan Ditolak</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pinjaman as $index => $pinjem)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pinjem->id }}</td>

                                    {{-- Item / Keterangan: ruangan (legacy) atau keterangan pinjaman (tujuan) --}}
                                    <td>
                                        @if(isset($pinjem->ruangan) && $pinjem->ruangan)
                                            {{ $pinjem->ruangan->nama }} ({{ $pinjem->ruangan->gedung ?? '-' }})
                                        @else
                                            {{ $pinjem->tujuan ?? $pinjem->alasan ?? 'Pinjaman Uang' }}
                                        @endif
                                    </td>

                                    {{-- Jumlah (jika ada) --}}
                                    <td>
                                        @if(isset($pinjem->jumlah))
                                            Rp {{ number_format($pinjem->jumlah,0,',','.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Fee --}}
                                    <td>
                                        @if(isset($pinjem->fee))
                                            Rp {{ number_format($pinjem->fee,0,',','.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Tenor / Angsuran --}}
                                    <td>
                                        @if(isset($pinjem->tenor_bulan) || isset($pinjem->angsuran_bulanan))
                                            {{ $pinjem->tenor_bulan ?? '-' }} bulan / 
                                            Rp {{ number_format($pinjem->angsuran_bulanan ?? 0,0,',','.') }}
                                        @else
                                            {{ isset($pinjem->mulai) && isset($pinjem->selesai) ? \Carbon\Carbon::parse($pinjem->mulai)->format('d-m-Y H:i') . ' - ' . \Carbon\Carbon::parse($pinjem->selesai)->format('d-m-Y H:i') : '-' }}
                                        @endif
                                    </td>

                                    {{-- Total Dibayar --}}
                                    <td>
                                        Rp {{ number_format($pinjem->cicilan->where('status', 'lunas')->sum('jumlah'), 0, ',', '.') }}
                                        /
                                        Rp {{ number_format($pinjem->jumlah + $pinjem->fee, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ isset($pinjem->mulai) ? \Carbon\Carbon::parse($pinjem->mulai)->format('d-m-Y H:i') : '-' }}
                                    </td>

                                    <td>
                                        @if($pinjem->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($pinjem->status == 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($pinjem->status == 'selesai')
                                            <span class="badge bg-primary">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">{{ ucfirst($pinjem->status) }}</span>
                                        @endif
                                    </td>

                                    <td>{{ $pinjem->alasan_ditolak ?? '-' }}</td>

                                    <td>
                                        @if($pinjem->status == 'pending')
                                            <button type="button" class="btn btn-primary btn-sm btn-edit-pinjam"
                                                data-pinjam='@json($pinjem)'>Edit</button>

                                            <form action="{{ route('pinjem.destroy', $pinjem->id) }}" 
                                                method="POST" 
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Edit</button>
                                            <button class="btn btn-danger btn-sm" disabled>Hapus</button>
                                        @endif

                                        @if($pinjem->status == 'disetujui')
                                            <a href="{{ route('pinjem.bukti', $pinjem->id) }}" target="_blank" class="btn btn-success btn-sm">
                                                <i class="fas fa-file-pdf"></i> Bukti PDF
                                            </a>
                                        @endif

                                        {{-- Jika ada bukti pembayaran (field bukti_pembayaran), tampilkan link --}}
                                        @if(!empty($pinjem->bukti_pembayaran))
                                            <a href="{{ asset($pinjem->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-1">Lihat Bukti</a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center">Tidak ada data peminjaman</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Peminjaman (sisa seperti sebelumnya) -->
<div class="modal fade" id="editPinjamModal" tabindex="-1" aria-labelledby="editPinjamLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="form-edit-pinjam" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editPinjamLabel">Edit Peminjaman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id" name="id">
          <div class="mb-3">
            <label for="edit_mulai" class="form-label">Waktu Mulai</label>
            <input type="datetime-local" class="form-control" id="edit_mulai" name="mulai" required>
          </div>
          <div class="mb-3">
            <label for="edit_selesai" class="form-label">Waktu Selesai (atau kosongkan jika tidak ada)</label>
            <input type="datetime-local" class="form-control" id="edit_selesai" name="selesai">
          </div>
          <div class="mb-3">
            <label for="edit_alasan" class="form-label">Tujuan / Keterangan</label>
            <input type="text" class="form-control" id="edit_alasan" name="alasan" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<footer class="footer">
    <div class="footer-bottom">
        Copyright &copy; {{ date('Y') }} - Developed by <a href="#">Informatika FT UNTIRTA</a>
    </div>
    <p class="rahasia">F A W, dkk</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Saat klik tombol edit
    document.querySelectorAll('.btn-edit-pinjam').forEach(btn => {
        btn.addEventListener('click', function() {
            const pinjam = JSON.parse(this.dataset.pinjam);
            document.getElementById('edit_id').value = pinjam.id || '';
            if(pinjam.mulai) document.getElementById('edit_mulai').value = pinjam.mulai.replace(' ', 'T');
            if(pinjam.selesai) document.getElementById('edit_selesai').value = pinjam.selesai.replace(' ', 'T');
            document.getElementById('edit_alasan').value = pinjam.tujuan ?? pinjam.alasan ?? '';
            document.getElementById('form-edit-pinjam').action = `/pinjem/${pinjam.id}`;
            const modalEl = document.getElementById('editPinjamModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });
    });

    // Submit form edit via AJAX (opsional)
    document.getElementById('form-edit-pinjam').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = this;
        const data = new FormData(form);
        const url = form.action;
        const token = document.querySelector('meta[name="csrf-token"]').content;

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: new URLSearchParams(data)
        });
        if (response.ok) {
            window.location.reload();
        } else {
            alert('Gagal update peminjaman');
        }
    });
});
</script>
<style>
.table-responsive table {
    width: 100% !important;
    min-width: 900px;
    table-layout: auto;
}
</style>
</body>
</html>