@extends('layouts.app')

@section('title', 'Manajemen Tugas - StaffHub Pro')

@section('page_header', 'Manajemen Tugas (Task)')

@section('breadcrumbs')
<span class="breadcrumb-item active">Daftar Tugas</span>
@endsection

@section('header_actions')
<div class="header-elements d-none d-md-block">
	<div class="d-flex justify-content-center">
		<a href="{{ route('task.create') }}" class="btn btn-primary"><i class="icon-plus3 mr-2"></i> Tambah Tugas Baru</a>
	</div>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-lg">
	<div class="card-header header-elements-inline bg-white">
		<h5 class="card-title font-weight-bold text-indigo"><i class="icon-list-numbered mr-2"></i> Daftar Tugas & Penugasan Karyawan</h5>
	</div>

	<div class="table-responsive">
		<table class="table table-hover table-striped">
			<thead>
				<tr class="bg-light">
					<th>#</th>
					<th>Nama Tugas</th>
					<th>Deskripsi</th>
					<th>Status</th>
					<th>Poin</th>
					<th>Deadline</th>
					<th>Karyawan Bertugas</th>
					<th class="text-center">Aksi</th>
				</tr>
			</thead>
			<tbody>
				@forelse($tasks as $index => $task)
				<tr>
					<td>{{ $index + 1 }}</td>
					<td class="font-weight-bold">{{ $task->nama_task }}</td>
					<td>{{ Str::limit($task->deskripsi, 50, '...') ?: '-' }}</td>
					<td>
						@if($task->status == 'Completed')
							<span class="badge badge-success">Completed</span>
						@elseif($task->status == 'In Progress')
							<span class="badge badge-warning">In Progress</span>
						@else
							<span class="badge badge-secondary">Pending</span>
						@endif
					</td>
					<td>
						<span class="badge badge-indigo font-weight-bold"><i class="icon-star-full2 mr-1"></i> {{ $task->poin ?? 0 }} Pts</span>
					</td>
					<td>{{ $task->deadline ? date('d-m-Y', strtotime($task->deadline)) : '-' }}</td>
					<td>
						@forelse($task->karyawans as $karyawan)
							<span class="badge badge-info mb-1"><i class="icon-user mr-1"></i> {{ $karyawan->nama }}</span>
						@empty
							<span class="text-muted font-italic font-size-xs">Belum ada karyawan ditugaskan</span>
						@endforelse
					</td>
					<td class="text-center">
						<a href="{{ route('task.edit', $task->id) }}" class="btn btn-sm btn-outline-primary mr-1"><i class="icon-pencil5"></i> Edit</a>
						<form action="{{ route('task.destroy', $task->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-sm btn-outline-danger"><i class="icon-trash"></i> Hapus</button>
						</form>
					</td>
				</tr>
				@empty
				<tr>
					<td colspan="7" class="text-center py-4 text-muted">
						<i class="icon-file-empty icon-2x d-block mb-2"></i> Belum ada data tugas. Klik <strong>Tambah Tugas Baru</strong> untuk menambahkan.
					</td>
				</tr>
				@endforelse
			</tbody>
		</table>
	</div>
</div>
@endsection
