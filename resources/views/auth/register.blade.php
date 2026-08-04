@extends('layouts.app')

@section('title', 'Register - StaffHub Pro')

@section('content')
<form class="login-form" action="{{ route('register') }}" method="POST" style="width: 100%; max-width: 420px;">
	@csrf
	<div class="card mb-0 shadow-lg border-0">
		<div class="card-body">
			<div class="text-center mb-3">
				<i class="icon-user-plus icon-2x text-slate-300 border-slate-300 border-3 rounded-round p-3 mb-3 mt-1"></i>
				<h5 class="mb-0 font-weight-semibold">Daftar Akun Baru</h5>
				<span class="d-block text-muted">Buat akun untuk mengelola data karyawan</span>
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama Lengkap" required autofocus>
				<div class="form-control-feedback">
					<i class="icon-user-check text-muted"></i>
				</div>
				@error('name')
					<span class="text-danger font-size-sm d-block mt-1">{{ $message }}</span>
				@enderror
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Alamat Email" required>
				<div class="form-control-feedback">
					<i class="icon-mention text-muted"></i>
				</div>
				@error('email')
					<span class="text-danger font-size-sm d-block mt-1">{{ $message }}</span>
				@enderror
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kata Sandi (Min 6 karakter)" required>
				<div class="form-control-feedback">
					<i class="icon-lock2 text-muted"></i>
				</div>
				@error('password')
					<span class="text-danger font-size-sm d-block mt-1">{{ $message }}</span>
				@enderror
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Kata Sandi" required>
				<div class="form-control-feedback">
					<i class="icon-shield-check text-muted"></i>
				</div>
			</div>

			<div class="form-group">
				<button type="submit" class="btn btn-primary btn-block font-weight-semibold">Register Sekarang <i class="icon-circle-right2 ml-2"></i></button>
			</div>

			<div class="text-center">
				<span class="text-muted">Sudah punya akun?</span> <a href="{{ route('login') }}" class="font-weight-semibold">Masuk di sini</a>
			</div>
		</div>
	</div>
</form>
@endsection
