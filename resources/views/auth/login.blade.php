@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="login-container container">
    <div class="login-form-box">
        <img src="{{ asset('images/logo.png') }}" alt="Login Logo" class="login-logo">
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" 
                   class="input-box @error('email') is-invalid @enderror" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="Email"
                   required>
            
            <input type="password" 
                   class="input-box @error('password') is-invalid @enderror" 
                   name="password" 
                   placeholder="Password"
                   required>
            
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
            
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
            
            <button type="submit" class="signin-btn">Login</button>
        </form>

        <div class="extra-links">
            <a href="{{ route('register') }}">Register</a> |
            <a href="{{ route('password.request') }}">Forget Password</a>
        </div>
    </div>
</div>
@endsection