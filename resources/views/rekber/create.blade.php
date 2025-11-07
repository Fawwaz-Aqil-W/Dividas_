@extends('layouts.app')

@section('title', 'Buat Transaksi Rekber')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header custom-header">
                    <h5 class="mb-0">Form Transaksi Rekening Bersama</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Anda akan bertindak sebagai <strong>Pembeli</strong>. Masukkan email penjual untuk memulai transaksi.</p>
                    <hr>
                    <form action="{{ route('rekber.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="penjual_email" class="form-label">Email Penjual</label>
                            <input type="email" class="form-control @error('penjual_email') is-invalid @enderror" id="penjual_email" name="penjual_email" value="{{ old('penjual_email') }}" required placeholder="Masukkan email penjual yang terdaftar">
                            @error('penjual_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_barang" class="form-label">Deskripsi Barang</label>
                            <textarea class="form-control @error('deskripsi_barang') is-invalid @enderror" id="deskripsi_barang" name="deskripsi_barang" rows="3" required placeholder="Contoh: Laptop ABC, Kondisi 90%, Lengkap dengan charger">{{ old('deskripsi_barang') }}</textarea>
                            @error('deskripsi_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Harga Barang (Termasuk Ongkir)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" required min="1000" placeholder="Total harga yang disepakati">
                            </div>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Buat Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection