@extends('layouts.app')

@section('title', 'Detail Transaksi Rekber')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header custom-header">
                    <h5 class="mb-0">Detail Transaksi #{{ $transaksi->id }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Transaksi</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($transaksi->status) }}</span></li>
                                <li class="list-group-item"><strong>Deskripsi:</strong> {{ $transaksi->deskripsi_barang }}</li>
                                <li class="list-group-item"><strong>Jumlah:</strong> Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</li>
                                <li class="list-group-item"><strong>Fee Platform:</strong> Rp {{ number_format($transaksi->fee, 0, ',', '.') }}</li>
                                <li class="list-group-item"><strong id="Total">Total Bayar:</strong> Rp {{ number_format($transaksi->jumlah + $transaksi->fee, 0, ',', '.') }}</li>
                                <li class="list-group-item"><strong>Tanggal Dibuat:</strong> {{ $transaksi->created_at->translatedFormat('d F Y H:i') }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Pihak Terlibat</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>Pembeli:</strong> {{ $transaksi->pembeli->nama }}</li>
                                <li class="list-group-item"><strong>Penjual:</strong> {{ $transaksi->penjual->nama }}</li>
                            </ul>
                        </div>
                    </div>

                    <hr>

                    {{-- Timeline Status --}}
                    <h6>Alur Transaksi</h6>
                    <ul class="timeline">
                        <li class="{{ in_array($transaksi->status, ['pending', 'bayar', 'kirim', 'selesai']) ? 'active' : '' }}">
                            <strong>Transaksi Dibuat</strong>
                            <p>Pembeli membuat kesepakatan dengan penjual.</p>
                        </li>
                        <li class="{{ in_array($transaksi->status, ['bayar', 'kirim', 'selesai']) ? 'active' : '' }}">
                            <strong>Pembayaran</strong>
                            <p>Pembeli melakukan pembayaran ke rekening Dividas.</p>
                        </li>
                        <li class="{{ in_array($transaksi->status, ['kirim', 'selesai']) ? 'active' : '' }}">
                            <strong>Pengiriman</strong>
                            <p>Penjual mengirimkan barang kepada pembeli.</p>
                        </li>
                        <li class="{{ $transaksi->status == 'selesai' ? 'active' : '' }}">
                            <strong>Selesai</strong>
                            <p>Pembeli mengonfirmasi penerimaan barang dan dana diteruskan ke penjual.</p>
                        </li>
                    </ul>

                    <hr>

                    {{-- Aksi untuk Pengguna --}}
                    <div class="aksi-container mt-4">
                        @if(auth()->id() == $transaksi->pembeli_id)
                            {{-- Aksi untuk Pembeli --}}
                            @if($transaksi->status == 'pending')
                                <h5>Aksi: Lakukan Pembayaran</h5>
                                <p>Silakan transfer sejumlah <strong>Rp {{ number_format($transaksi->jumlah + $transaksi->fee, 0, ',', '.') }}</strong> ke rekening berikut dan unggah bukti pembayaran.</p>
                                <p><strong>BCA: 1234567890 a.n. PT Dividas Indonesia</strong></p>
                                <form action="{{ route('rekber.buyerConfirmPayment', $transaksi->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="bukti_pembayaran" class="form-label">Unggah Bukti Pembayaran</label>
                                        <input type="file" name="bukti_pembayaran" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Saya Sudah Bayar</button>
                                </form>
                            @elseif($transaksi->status == 'kirim')
                                <h5>Aksi: Konfirmasi Penerimaan Barang</h5>
                                <p>Apakah Anda sudah menerima barang dari penjual dalam kondisi baik?</p>
                                {{-- Anda perlu membuat route dan controller untuk ini --}}
                                <form action="#" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Ya, Barang Sudah Diterima</button>
                                </form>
                            @endif
                        @elseif(auth()->id() == $transaksi->penjual_id)
                            {{-- Aksi untuk Penjual --}}
                            @if($transaksi->status == 'bayar')
                                <h5>Aksi: Kirim Barang</h5>
                                <p>Pembeli sudah melakukan pembayaran. Silakan kirim barang dan unggah bukti pengiriman (resi).</p>
                                <form action="{{ route('rekber.sellerConfirmDelivery', $transaksi->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="bukti_pengiriman" class="form-label">Unggah Bukti Pengiriman</label>
                                        <input type="file" name="bukti_pengiriman" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Saya Sudah Kirim Barang</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .timeline { list-style: none; padding: 0; position: relative; }
    .timeline:before { content: ''; position: absolute; top: 0; bottom: 0; width: 4px; background: #e9ecef; left: 20px; margin-left: -2px; }
    .timeline > li { margin-bottom: 20px; position: relative; padding-left: 55px; }
    .timeline > li:before { content: ''; background: white; display: inline-block; position: absolute; border-radius: 50%; border: 3px solid #ced4da; left: 20px; width: 20px; height: 20px; z-index: 1; margin-left: -10px; }
    .timeline > li.active:before { border-color: #0d6efd; background: #0d6efd; }
    .timeline > li p { margin-bottom: 0; }
</style>
@endpush