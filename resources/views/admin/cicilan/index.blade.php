@extends('layouts.admin')

@section('title', 'Kelola Cicilan')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Kelola Cicilan Peminjam</h3>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header">
            Filter Cicilan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.cicilan.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="peminjam" class="form-label">Nama Peminjam</label>
                    <input type="text" class="form-control" id="peminjam" name="peminjam" value="{{ request('peminjam') }}">
                </div>
                <div class="col-md-3">
                    <label for="pinjaman_id" class="form-label">ID Pinjaman</label>
                    <input type="number" class="form-control" id="pinjaman_id" name="pinjaman_id" value="{{ request('pinjaman_id') }}">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('admin.cicilan.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Cicilan</th>
                            <th>Peminjam</th>
                            <th>Pinjaman ID</th>
                            <th>Jumlah</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cicilans as $cicilan)
                        <tr>
                            <td>#{{ $cicilan->id }}</td>
                            <td>{{ $cicilan->pinjaman->user->nama ?? '-' }}</td>
                            <td>#{{ $cicilan->pinjaman_id }}</td>
                            <td>Rp {{ number_format($cicilan->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $cicilan->jatuh_tempo->translatedFormat('d M Y') }}</td>
                            <td>
                                @if($cicilan->status == 'menunggu_verifikasi')
                                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                @elseif($cicilan->status == 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-danger">Belum Dibayar</span>
                                @endif
                            </td>
                            <td>
                                @if($cicilan->status == 'menunggu_verifikasi')
                                    <a href="{{ asset($cicilan->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                                    <button class="btn btn-sm btn-success approve-btn" data-id="{{ $cicilan->id }}">Setujui</button>
                                    <button class="btn btn-sm btn-danger reject-btn" data-id="{{ $cicilan->id }}">Tolak</button>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>Tidak ada aksi</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data cicilan.</td>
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

    async function handleCicilanAction(url, options = {}) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                ...options
            });
            const data = await response.json();
            alert(data.message);
            if (response.ok) {
                window.location.reload();
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi.');
        }
    }

    // Approve
    document.querySelectorAll('.approve-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm('Anda yakin ingin menyetujui pembayaran cicilan ini?')) {
                const url = `/admin/cicilan/${btn.dataset.id}/approve`;
                handleCicilanAction(url);
            }
        });
    });

    // Reject
    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const reason = prompt('Masukkan alasan penolakan:');
            if (reason) {
                const url = `/admin/cicilan/${btn.dataset.id}/reject`;
                const options = {
                    body: JSON.stringify({ reason: reason })
                };
                handleCicilanAction(url, options);
            } else if (reason !== null) {
                alert('Alasan penolakan tidak boleh kosong.');
            }
        });
    });
});
</script>
@endpush