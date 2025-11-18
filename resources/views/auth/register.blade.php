@extends('layouts.app')

@section('content')
<style>
    .login-wrapper { min-height: 100vh; }
    .login-card { border-radius: 18px; overflow: hidden; }
    .login-left { background: linear-gradient(180deg, #e9f7ef, #ffffff); display:flex; align-items:center; justify-content:center; }
    .login-illustration { max-width: 80%; height: auto; }
    .btn-success { background-color: #2f8f60; border-color: #2f8f60; }
    .btn-success:hover { background-color: #277953; border-color: #277953; }
    .form-control { border-radius: 999px; padding: .6rem .9rem; }
</style>

<div class="login-wrapper d-flex justify-content-center align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow-lg login-card">
          <div class="row g-0">
            <div class="col-md-5 login-left p-4">
              <img class="login-illustration" alt="Illustration" src="{{ asset('images/login-illustration.png') }}">
            </div>
            <div class="col-md-7 p-4 p-lg-5">
              <div class="mb-3">
                <h3 class="fw-bold mb-1">Register</h3>
                <div class="text-muted">Buat akun pengguna untuk mengakses fitur galeri (bukan admin).</div>
              </div>

              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form method="POST" action="{{ route('register.post') }}" class="mt-3">
                @csrf
                <div class="mb-3">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                  <label class="form-label">Konfirmasi Password</label>
                  <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-success w-100" type="submit">Buat Akun</button>
              </form>

              <div class="mt-4 text-center text-muted small">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
