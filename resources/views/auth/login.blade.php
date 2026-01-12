@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg" style="background-color: #1e293b; border-radius: 20px;">
                <div class="card-header bg-transparent border-0 text-center pt-4">
                    <h4 class="text-white fw-bold">LOGIN POLIPNL</h4>
                    <small class="text-secondary">Silahkan masuk ke akun anda</small>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf <div class="mb-3">
                            <label class="text-secondary small">Email Address</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                            @error('email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="text-secondary small">Password</label>
                            <input type="password" name="password" class="form-control bg-dark text-white border-0 @error('password') is-invalid @enderror" required>
                            @error('password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label text-secondary small" for="remember">Ingat Saya</label>
                        </div>

                        <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2">LOGIN SEKARANG</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection