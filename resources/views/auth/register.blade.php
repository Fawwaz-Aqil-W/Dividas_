@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<section class="register-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm">
                    <h2 class="text-center mb-4">Daftar Akun</h2>
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" id="nik" name="nik" 
                                class="form-control @error('nik') is-invalid @enderror" 
                                value="{{ old('nik') }}" required 
                                pattern="[0-9]{16}" 
                                title="NIK harus 16 digit angka"
                                maxlength="16" />
                            @error('nik')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" 
                                class="form-control @error('nama') is-invalid @enderror" 
                                value="{{ old('nama') }}" required />
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                value="{{ old('email') }}" required />
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. Handphone</label>
                            <input type="tel" id="no_hp" name="no_hp" 
                                class="form-control @error('no_hp') is-invalid @enderror" 
                                value="{{ old('no_hp') }}" required 
                                pattern="[0-9]{10,13}"
                                title="Nomor HP harus 10-13 digit angka" />
                            @error('no_hp')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Pekerjaan" class="form-label">Pekerjaan (Opsional)</label>
                            <input type="text" id="Pekerjaan" name="Pekerjaan" 
                                class="form-control @error('Pekerjaan') is-invalid @enderror" 
                                value="{{ old('Pekerjaan') }}" />
                            @error('Pekerjaan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="rekening" class="form-label">No. Rekening (Opsional)</label>
                            <input type="text" id="rekening" name="rekening" 
                                class="form-control @error('rekening') is-invalid @enderror" 
                                value="{{ old('rekening') }}" 
                                pattern="[0-9]*"
                                title="Hanya boleh angka" />
                            @error('rekening')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_bank" class="form-label">Nama Bank (Opsional)</label>
                            <select id="nama_bank" name="nama_bank" 
                                class="form-select @error('nama_bank') is-invalid @enderror">
                                <option value="">-- Pilih Bank --</option>
                                <option value="BCA" {{ old('nama_bank') == 'BCA' ? 'selected' : '' }}>BCA</option>
                                <option value="BNI" {{ old('nama_bank') == 'BNI' ? 'selected' : '' }}>BNI</option>
                                <option value="BRI" {{ old('nama_bank') == 'BRI' ? 'selected' : '' }}>BRI</option>
                                <option value="Mandiri" {{ old('nama_bank') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                            </select>
                            @error('nama_bank')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                required minlength="8" />
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" 
                                name="password_confirmation" class="form-control" 
                                required minlength="8" />
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="signin-btn">Daftar</button>
                        </div>
                    </form>
                    <p class="mt-3 text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection