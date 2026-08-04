@extends('layouts.app')

@section('title', 'Selamat Datang - StaffHub Pro')

@section('content')
<div class="text-center my-5 py-4">
	<div class="display-4 text-indigo-400 font-weight-bold mb-2">
		<i class="icon-users4 icon-2x text-indigo"></i><br>
		StaffHub Pro
	</div>
	<p class="text-muted font-size-lg mb-4">Sistem CRUD Management Data Karyawan & Departemen</p>

	@auth
		<a href="{{ route('karyawan.index') }}" class="btn btn-primary btn-lg"><i class="icon-users4 mr-2"></i> Kelola Data Karyawan</a>
	@else
		<a href="{{ route('login') }}" class="btn btn-primary btn-lg mr-2"><i class="icon-reading mr-2"></i> Masuk Sekarang</a>
		<a href="{{ route('register') }}" class="btn btn-light btn-lg"><i class="icon-user-plus mr-2"></i> Daftar Akun Baru</a>
	@endauth
</div>
@endsection
