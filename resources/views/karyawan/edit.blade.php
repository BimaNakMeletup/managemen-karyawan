@extends('layouts.app')

@section('title', 'Edit Karyawan - StaffHub Pro')

@section('page_header', 'Edit Data Karyawan')

@section('breadcrumbs')
<a href="{{ route('karyawan.index') }}" class="breadcrumb-item">Data Karyawan</a>
<span class="breadcrumb-item active">Edit</span>
@endsection

@section('content')
<div class="row">
	<div class="col-md-10 offset-md-1">
		<div class="card">
			<div class="card-header header-elements-inline bg-white">
				<h5 class="card-title font-weight-semibold">Perbarui Informasi Karyawan #{{ $karyawan->nip }}</h5>
				<div class="header-elements">
					<a href="{{ route('karyawan.index') }}" class="btn btn-light"><i class="icon-arrow-left13 mr-1"></i> Kembali</a>
				</div>
			</div>

			<div class="card-body">
				<form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
					@csrf
					@method('PUT')

					<div class="form-group row">
						<label for="nip" class="col-lg-3 col-form-label font-weight-semibold">NIP <span class="text-danger">*</span></label>
						<div class="col-lg-9">
							<input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $karyawan->nip) }}" required>
							@error('nip')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
						</div>
					</div>

					<div class="form-group row">
						<label for="nama" class="col-lg-3 col-form-label font-weight-semibold">Nama Lengkap <span class="text-danger">*</span></label>
						<div class="col-lg-9">
							<input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $karyawan->nama) }}" required>
							@error('nama')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
						</div>
					</div>

					<div class="form-group row">
						<label for="email" class="col-lg-3 col-form-label font-weight-semibold">Email <span class="text-danger">*</span></label>
						<div class="col-lg-9">
							<input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $karyawan->email) }}" required>
							@error('email')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
						</div>
					</div>

					<div class="form-group row">
						<label for="jabatan" class="col-lg-3 col-form-label font-weight-semibold">Jabatan <span class="text-danger">*</span></label>
						<div class="col-lg-9">
							<input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $karyawan->jabatan) }}" required>
							@error('jabatan')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
						</div>
					</div>

					<div class="form-group row">
						<label for="departemen_id" class="col-lg-3 col-form-label font-weight-semibold">Departemen <span class="text-danger">*</span></label>
						<div class="col-lg-9">
							<select name="departemen_id" id="departemen_id" class="form-control @error('departemen_id') is-invalid @enderror" required>
								@foreach($departemen as $dep)
									<option value="{{ $dep->id }}" {{ old('departemen_id', $karyawan->departemen_id) == $dep->id ? 'selected' : '' }}>
										{{ $dep->kode_departemen }} - {{ $dep->nama_departemen }}
									</option>
								@endforeach
							</select>
							@error('departemen_id')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
						</div>
					</div>

					<div class="form-group row">
						<label for="foto" class="col-lg-3 col-form-label font-weight-semibold">Foto Profil (Opsional)</label>
						<div class="col-lg-9">
							<input type="file" name="foto" id="foto" class="form-control-plaintext @error('foto') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
							@error('foto')
								<span class="form-text text-danger">{{ $message }}</span>
							@enderror
							<div class="mt-2" id="previewContainer">
								@php
									$currentFoto = $karyawan->foto ? asset('storage/' . $karyawan->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($karyawan->nama) . '&color=4F46E5&background=E0E7FF';
								@endphp
								<img id="imgPreview" src="{{ $currentFoto }}" alt="Foto Profil" class="rounded-circle border shadow-sm" style="width: 90px; height: 90px; object-fit: cover;">
							</div>
						</div>
					</div>

					<div class="text-right mt-4">
						<a href="{{ route('karyawan.index') }}" class="btn btn-light mr-2">Batal</a>
						<button type="submit" class="btn btn-primary"><i class="icon-checkmark3 mr-1"></i> Update Data</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('imgPreview');
            output.src = reader.result;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
