@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Card untuk Informasi Pribadi --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header custom-header">
                        <h5 class="mb-0">Edit Informasi Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" value="{{ $user->nik }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. Handphone</label>
                            <input type="tel" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required>
                            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="Pekerjaan" class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control @error('Pekerjaan') is-invalid @enderror" id="Pekerjaan" name="Pekerjaan" value="{{ old('Pekerjaan', $user->Pekerjaan) }}">
                            @error('Pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Card untuk Informasi Bank --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header custom-header">
                        <h5 class="mb-0">Edit Informasi Bank (Opsional)</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="rekening" class="form-label">No. Rekening</label>
                            <input type="text" class="form-control @error('rekening') is-invalid @enderror" id="rekening" name="rekening" value="{{ old('rekening', $user->rekening) }}">
                            @error('rekening')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_bank" class="form-label">Nama Bank</label>
                            <select id="nama_bank" name="nama_bank" class="form-select @error('nama_bank') is-invalid @enderror">
                                <option value="">-- Pilih Bank --</option>
                                @php $banks = ['BCA', 'BNI', 'BRI', 'Mandiri']; @endphp
                                @foreach($banks as $bank)
                                    <option value="{{ $bank }}" {{ old('nama_bank', $user->nama_bank) == $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                @endforeach
                            </select>
                            @error('nama_bank')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Card untuk Ganti Password --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header custom-header">
                        <h5 class="mb-0">Ganti Password (Opsional)</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('profile.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection