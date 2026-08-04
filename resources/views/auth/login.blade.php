@extends('layouts.app')

@section('title', 'Login - StaffHub Pro')

@section('content')
<form class="login-form" action="{{ route('login') }}" method="POST" style="width: 100%; max-width: 380px;">
	@csrf
	<div class="card mb-0 shadow-lg border-0">
		<div class="card-body">
			<div class="text-center mb-3">
				<i class="icon-reading icon-2x text-slate-300 border-slate-300 border-3 rounded-round p-3 mb-3 mt-1"></i>
				<h5 class="mb-0 font-weight-semibold">Masuk ke Akun</h5>
				<span class="d-block text-muted">Masukkan kredensial Anda di bawah ini</span>
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Alamat Email" required autofocus>
				<div class="form-control-feedback">
					<i class="icon-user text-muted"></i>
				</div>
				@error('email')
					<span class="text-danger font-size-sm d-block mt-1">{{ $message }}</span>
				@enderror
			</div>

			<div class="form-group form-group-feedback form-group-feedback-left">
				<input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kata Sandi" required>
				<div class="form-control-feedback">
					<i class="icon-lock2 text-muted"></i>
				</div>
				@error('password')
					<span class="text-danger font-size-sm d-block mt-1">{{ $message }}</span>
				@enderror
			</div>

			<div class="form-group d-flex align-items-center justify-content-between">
				<div class="form-check mb-0">
					<label class="form-check-label">
						<input type="checkbox" name="remember" class="form-input-styled" {{ old('remember') ? 'checked' : '' }}>
						Ingat Saya
					</label>
				</div>
			</div>

			<div class="form-group">
				<button type="submit" class="btn btn-primary btn-block font-weight-semibold">Masuk Sekarang <i class="icon-circle-right2 ml-2"></i></button>
			</div>

			<div class="text-center">
				<span class="text-muted">Belum punya akun?</span> <a href="{{ route('register') }}" class="font-weight-semibold">Daftar Akun Baru</a>
			</div>
		</div>
	</div>
</form>
@endsection
