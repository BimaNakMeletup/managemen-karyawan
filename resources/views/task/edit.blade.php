@extends('layouts.app')

@section('title', 'Edit Tugas - StaffHub Pro')

@section('page_header', 'Edit Tugas')

@section('breadcrumbs')
<a href="{{ route('task.index') }}" class="breadcrumb-item">Daftar Tugas</a>
<span class="breadcrumb-item active">Edit Tugas</span>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-lg">
	<div class="card-header bg-white header-elements-inline">
		<h5 class="card-title font-weight-bold text-indigo"><i class="icon-pencil5 mr-2"></i> Edit Data Tugas & Penugasan Karyawan</h5>
	</div>

	<form action="{{ route('task.update', $task->id) }}" method="POST">
		@csrf
		@method('PUT')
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
				<input type="text" name="nama_task" class="form-control @error('nama_task') is-invalid @enderror" value="{{ old('nama_task', $task->nama_task) }}" required>
			</div>

			<div class="form-group">
				<label class="font-weight-bold">Deskripsi Tugas</label>
				<textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $task->deskripsi) }}</textarea>
			</div>

			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Status <span class="text-danger">*</span></label>
						<select name="status" class="form-control" required>
							<option value="Pending" {{ old('status', $task->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
							<option value="In Progress" {{ old('status', $task->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
							<option value="Completed" {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Jumlah Poin Tugas</label>
						<input type="number" name="poin" class="form-control" min="0" value="{{ old('poin', $task->poin ?? 0) }}" placeholder="Misal: 10, 50, 100">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label class="font-weight-bold">Deadline / Tanggal Target</label>
						<input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}">
					</div>
				</div>
			</div>

			<hr class="my-4">

			<div class="form-group">
				<label class="font-weight-bold d-block text-indigo font-size-lg mb-2">
					<i class="icon-users4 mr-2"></i> Karyawan yang Ditugaskan:
				</label>
				<p class="text-muted font-size-sm mb-3">Centang untuk menambahkan karyawan atau hilangkan centang untuk menghapus penugasan.</p>

				<div class="row">
					@forelse($karyawans as $karyawan)
					@php
						$isChecked = is_array(old('karyawan_ids'))
							? in_array($karyawan->id, old('karyawan_ids'))
							: in_array($karyawan->id, $selectedKaryawanIds);
					@endphp
					<div class="col-md-4 col-sm-6 mb-2">
						<div class="custom-control custom-checkbox p-2 border rounded bg-light">
							<input type="checkbox" name="karyawan_ids[]" value="{{ $karyawan->id }}" id="karyawan_{{ $karyawan->id }}" class="custom-control-input" {{ $isChecked ? 'checked' : '' }}>
							<label class="custom-control-label font-weight-semibold cursor-pointer w-100" for="karyawan_{{ $karyawan->id }}">
								{{ $karyawan->nama }}
								<span class="d-block font-weight-normal font-size-xs text-muted">{{ $karyawan->jabatan }} • {{ $karyawan->departemen ? $karyawan->departemen->nama_departemen : '-' }}</span>
							</label>
						</div>
					</div>
					@empty
					<div class="col-12">
						<div class="alert alert-warning mb-0">Belum ada data karyawan.</div>
					</div>
					@endforelse
				</div>
			</div>
		</div>

		<div class="card-footer bg-white d-flex justify-content-between align-items-center">
			<a href="{{ route('task.index') }}" class="btn btn-light"><i class="icon-cross2 mr-1"></i> Batal</a>
			<button type="submit" class="btn btn-primary"><i class="icon-checkmark3 mr-1"></i> Perbarui Tugas</button>
		</div>
	</form>
</div>
@endsection
