@extends('layouts.app')

@section('title', 'Tambah Tugas Baru - StaffHub Pro')

@section('page_header', 'Tambah Tugas Baru')

@section('breadcrumbs')
<a href="{{ route('task.index') }}" class="breadcrumb-item">Daftar Tugas</a>
<span class="breadcrumb-item active">Tambah Tugas</span>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-lg">
	<div class="card-header bg-white header-elements-inline">
		<h5 class="card-title font-weight-bold text-indigo"><i class="icon-plus3 mr-2"></i> Form Input Tugas & Penugasan Karyawan</h5>
	</div>

	<form action="{{ route('task.store') }}" method="POST">
		@csrf
		<div class="card-body">
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul class="mb-0">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<div class="form-group">
				<label class="font-weight-bold">Nama Tugas <span class="text-danger">*</span></label>
				<input type="text" name="nama_task" class="form-control @error('nama_task') is-invalid @enderror" value="{{ old('nama_task') }}" placeholder="Masukkan nama tugas..." required>
			</div>

			<div class="form-group">
				<label class="font-weight-bold">Deskripsi Tugas</label>
				<textarea name="deskripsi" class="form-control" rows="4" placeholder="Detail petunjuk pengerjaan tugas...">{{ old('deskripsi') }}</textarea>
			</div>

			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Status <span class="text-danger">*</span></label>
						<select name="status" class="form-control" required>
							<option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
							<option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
							<option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Jumlah Poin Tugas</label>
						<input type="number" name="poin" class="form-control" min="0" value="{{ old('poin', 10) }}" placeholder="Misal: 10, 50, 100">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Deadline / Tanggal Target</label>
						<input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
					</div>
				</div>
			</div>

			<hr class="my-4">

			<div class="form-group">
				<label class="font-weight-bold d-block text-indigo font-size-lg mb-2">
					<i class="icon-users4 mr-2"></i> Pilih Karyawan yang Ditugaskan:
				</label>
				<p class="text-muted font-size-sm mb-3">Pilih satu atau lebih karyawan yang akan bertanggung jawab mengerjakan tugas ini.</p>

				<div class="row">
					@forelse($karyawans as $karyawan)
					<div class="col-md-4 col-sm-6 mb-2">
						<div class="custom-control custom-checkbox p-2 border rounded bg-light">
							<input type="checkbox" name="karyawan_ids[]" value="{{ $karyawan->id }}" id="karyawan_{{ $karyawan->id }}" class="custom-control-input" {{ is_array(old('karyawan_ids')) && in_array($karyawan->id, old('karyawan_ids')) ? 'checked' : '' }}>
							<label class="custom-control-label font-weight-semibold cursor-pointer w-100" for="karyawan_{{ $karyawan->id }}">
								{{ $karyawan->nama }}
								<span class="d-block font-weight-normal font-size-xs text-muted">{{ $karyawan->jabatan }} • {{ $karyawan->departemen ? $karyawan->departemen->nama_departemen : '-' }}</span>
							</label>
						</div>
					</div>
					@empty
					<div class="col-12">
						<div class="alert alert-warning mb-0">Belum ada data karyawan. Tambahkan data karyawan terlebih dahulu.</div>
					</div>
					@endforelse
				</div>
			</div>
		</div>

		<div class="card-footer bg-white d-flex justify-content-between align-items-center">
			<a href="{{ route('task.index') }}" class="btn btn-light"><i class="icon-cross2 mr-1"></i> Batal</a>
			<button type="submit" class="btn btn-primary"><i class="icon-checkmark3 mr-1"></i> Simpan Tugas</button>
		</div>
	</form>
</div>
@endsection
