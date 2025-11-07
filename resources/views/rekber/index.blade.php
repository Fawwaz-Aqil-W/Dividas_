@extends('layouts.app')

@section('title', 'Transaksi Rekber')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header custom-header d-flex justify-content-between align-items-center">
                    <h4>Daftar Transaksi Rekber Anda</h4>
                    <a href="{{ route('rekber.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Transaksi Baru
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Peran Anda</th>
                                    <th>Pihak Lain</th>
                                    <th>Deskripsi Barang</th>
                                    <th>Jumlah</th>
                                    <th>Fee</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksis as $trx)
                                <tr>
                                    <td>#{{ $trx->id }}</td>
                                    <td>
                                        @if($trx->pembeli_id == auth()->id())
                                            <span class="badge bg-info">Pembeli</span>
                                        @else
                                            <span class="badge bg-success">Penjual</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($trx->pembeli_id == auth()->id())
                                            {{ $trx->penjual->nama }} (Penjual)
                                        @else
                                            {{ $trx->pembeli->nama }} (Pembeli)
                                        @endif
                                    </td>
                                    <td>{{ $trx->deskripsi_barang }}</td>
                                    <td>Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($trx->fee, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($trx->status) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('rekber.show', $trx->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Anda belum memiliki transaksi Rekber.</td>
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
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush