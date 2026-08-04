@extends('layouts.app')

@section('title', 'Data Karyawan - StaffHub Pro')

@section('page_header', 'Manajemen Karyawan')

@section('breadcrumbs')
<span class="breadcrumb-item active">Data Karyawan</span>
@endsection

@section('header_actions')
<div class="header-elements d-none d-md-block">
	<div class="d-flex justify-content-center">
		<a href="{{ route('karyawan.export-excel') }}" class="btn btn-link btn-float text-default"><i class="icon-file-excel text-success font-size-lg"></i><span>Export Excel</span></a>
		<a href="{{ route('karyawan.export-pdf') }}" target="_blank" class="btn btn-link btn-float text-default"><i class="icon-file-pdf text-danger font-size-lg"></i><span>Export PDF</span></a>
		<a href="{{ route('karyawan.create') }}" class="btn btn-link btn-float text-default"><i class="icon-user-plus text-primary font-size-lg"></i><span>Tambah Karyawan</span></a>
	</div>
</div>
@endsection

@section('content')
<!-- Dashboard Quick Stats Header -->
<div class="row mb-3">
	<div class="col-sm-6 col-xl-4">
		<div class="card card-body bg-indigo-400 text-white has-bg-image rounded-lg shadow-sm border-0 mb-3 mb-xl-0">
			<div class="media">
				<div class="mr-3 align-self-center">
					<i class="icon-users4 icon-3x opacity-75"></i>
				</div>
				<div class="media-body text-right">
					<h3 class="font-weight-semibold mb-0" id="statTotalKaryawan">-</h3>
					<span class="text-uppercase font-size-sm font-weight-bold opacity-75">Total Karyawan Aktif</span>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-xl-4">
		<div class="card card-body bg-teal-400 text-white has-bg-image rounded-lg shadow-sm border-0 mb-3 mb-xl-0">
			<div class="media">
				<div class="mr-3 align-self-center">
					<i class="icon-office icon-3x opacity-75"></i>
				</div>
				<div class="media-body text-right">
					<h3 class="font-weight-semibold mb-0">{{ \App\Model\M_Departemen::count() }}</h3>
					<span class="text-uppercase font-size-sm font-weight-bold opacity-75">Departemen Aktif</span>
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-xl-4">
		<div class="card card-body bg-warning-400 text-white has-bg-image rounded-lg shadow-sm border-0">
			<div class="media">
				<div class="mr-3 align-self-center">
					<i class="icon-trash icon-3x opacity-75"></i>
				</div>
				<div class="media-body text-right">
					<h3 class="font-weight-semibold mb-0" id="statTrashedCount">-</h3>
					<span class="text-uppercase font-size-sm font-weight-bold opacity-75">Data Terhapus (Trash)</span>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Data Table Card -->
<div class="card shadow-sm border-0 rounded-lg">
	<div class="card-header header-elements-inline bg-white py-3 border-bottom">
		<div class="d-flex align-items-center">
			<div class="bg-primary-100 text-primary p-2 rounded-circle mr-3">
				<i class="icon-users4 font-size-lg"></i>
			</div>
			<div>
				<h5 class="card-title font-weight-bold mb-0">Daftar Karyawan</h5>
				<small class="text-muted">Gunakan tab di bawah untuk beralih antara Data Aktif dan Data Terhapus (Soft Delete).</small>
			</div>
		</div>
		<div class="header-elements">
			<a href="{{ route('karyawan.create') }}" class="btn btn-primary rounded-pill font-weight-semibold shadow-sm px-3">
				<i class="icon-plus3 mr-1"></i> Tambah Karyawan
			</a>
			<a href="{{ route('karyawan.export-excel') }}" class="btn btn-outline-success rounded-pill font-weight-semibold ml-2 px-3 shadow-sm">
				<i class="icon-file-excel mr-1"></i> Excel
			</a>
			<a href="{{ route('karyawan.export-pdf') }}" target="_blank" class="btn btn-outline-danger rounded-pill font-weight-semibold ml-2 px-3 shadow-sm">
				<i class="icon-file-pdf mr-1"></i> PDF
			</a>
		</div>
	</div>

	<!-- Status Filter Tabs -->
	<div class="bg-light px-3 pt-3 border-bottom">
		<ul class="nav nav-tabs nav-tabs-bottom mb-0 border-bottom-0">
			<li class="nav-item">
				<a href="#" class="nav-link active font-weight-semibold btn-filter-status" data-status="active">
					<i class="icon-user-check mr-1 text-success"></i> Data Aktif
					<span class="badge badge-pill bg-success-400 ml-1" id="badgeActiveCount">0</span>
				</a>
			</li>
			<li class="nav-item">
				<a href="#" class="nav-link font-weight-semibold btn-filter-status text-muted" data-status="trashed">
					<i class="icon-trash mr-1 text-danger"></i> Sampah / Soft Deleted
					<span class="badge badge-pill bg-danger-400 ml-1" id="badgeTrashedCount">0</span>
				</a>
			</li>
		</ul>
	</div>

	<div class="table-responsive">
		<table class="table datatable-basic table-hover align-middle" id="karyawanTable" style="width:100%;">
			<thead class="bg-light">
				<tr>
					<th class="font-weight-bold" width="60">Foto</th>
					<th class="font-weight-bold" width="120">NIP</th>
					<th class="font-weight-bold">Nama Karyawan</th>
					<th class="font-weight-bold">Email</th>
					<th class="font-weight-bold">Jabatan</th>
					<th class="font-weight-bold">Departemen</th>
					<th class="text-center font-weight-bold" width="160">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<!-- Server-side DataTables -->
			</tbody>
		</table>
	</div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var currentStatus = 'active';

        // Setup CSRF header for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTable
        var table = $('#karyawanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('karyawan.data') }}",
                data: function(d) {
                    d.status = currentStatus;
                },
                dataSrc: function(json) {
                    if (json.activeCount !== undefined) {
                        $('#statTotalKaryawan').text(json.activeCount);
                        $('#badgeActiveCount').text(json.activeCount);
                    }
                    if (json.trashedCount !== undefined) {
                        $('#statTrashedCount').text(json.trashedCount);
                        $('#badgeTrashedCount').text(json.trashedCount);
                    }
                    return json.data;
                }
            },
            columns: [
                { data: 'foto', name: 'foto', orderable: false, searchable: false, className: 'text-center' },
                { data: 'nip', name: 'nip' },
                { data: 'nama', name: 'nama' },
                { data: 'email', name: 'email' },
                { data: 'jabatan', name: 'jabatan' },
                { data: 'departemen', name: 'departemen' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            autoWidth: false,
            dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
            language: {
                search: '<span class="font-weight-semibold mr-1"><i class="icon-search4 mr-1 text-muted"></i> Filter:</span> _INPUT_',
                searchPlaceholder: 'Ketik NIP, Nama, Email...',
                lengthMenu: '<span class="font-weight-semibold mr-1">Tampilkan:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;' },
                emptyTable: 'Belum ada data karyawan',
                processing: '<div class="p-3 text-center text-muted"><i class="icon-spinner2 spinner mr-2"></i> Memuat data karyawan...</div>'
            }
        });

        // Filter Tabs Click Event
        $('.btn-filter-status').on('click', function(e) {
            e.preventDefault();
            $('.btn-filter-status').removeClass('active text-primary').addClass('text-muted');
            $(this).addClass('active text-primary').removeClass('text-muted');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        // Event Delegation for Delete Button (Soft Delete)
        $(document).on('click', '.btn-delete-karyawan', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama') || 'karyawan ini';

            var executeDelete = function() {
                $.ajax({
                    url: "{{ url('karyawan') }}/" + id,
                    type: 'POST',
                    data: {
                        "_method": "DELETE",
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            if (typeof Swal === 'function') {
                                Swal.fire({
                                    title: 'Berhasil Hapus!',
                                    text: response.message || 'Data karyawan dimasukkan ke kotak sampah.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else if (typeof swal === 'function') {
                                swal('Berhasil!', response.message || 'Data dimasukkan ke kotak sampah.', 'success');
                            } else {
                                alert(response.message || 'Data dimasukkan ke kotak sampah.');
                            }
                            table.ajax.reload(null, false);
                        } else {
                            if (typeof Swal === 'function') {
                                Swal.fire('Gagal!', response.message || 'Gagal menghapus data.', 'error');
                            } else {
                                alert(response.message || 'Gagal menghapus data.');
                            }
                        }
                    },
                    error: function(xhr) {
                        var errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menghapus data.';
                        if (typeof Swal === 'function') {
                            Swal.fire('Error!', errorMsg, 'error');
                        } else {
                            alert(errorMsg);
                        }
                    }
                });
            };

            if (typeof Swal === 'function') {
                Swal.fire({
                    title: 'Hapus Data Karyawan?',
                    html: 'Apakah Anda yakin ingin menghapus <b>' + nama + '</b>?<br><small class="text-muted">Data ini akan dipindahkan ke folder Sampah (Soft Delete).</small>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="icon-trash mr-1"></i> Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then(function(result) {
                    if (result.value || result.isConfirmed) {
                        executeDelete();
                    }
                });
            } else if (typeof swal === 'function') {
                var res = swal({
                    title: 'Apakah Anda yakin?',
                    text: 'Data ' + nama + ' akan dipindahkan ke Sampah.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }, function(isConfirm) {
                    if (isConfirm) {
                        executeDelete();
                    }
                });
                if (res && typeof res.then === 'function') {
                    res.then(function(result) {
                        if (result.value || result.isConfirmed) {
                            executeDelete();
                        }
                    });
                }
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus data ' + nama + '?')) {
                    executeDelete();
                }
            }
        });

        // Event Delegation for Restore Button
        $(document).on('click', '.btn-restore-karyawan', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama') || 'karyawan ini';

            var executeRestore = function() {
                $.ajax({
                    url: "{{ url('karyawan') }}/" + id + "/restore",
                    type: 'POST',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            if (typeof Swal === 'function') {
                                Swal.fire({
                                    title: 'Berhasil Restorasi!',
                                    text: response.message || 'Data karyawan telah dikembalikan ke daftar aktif.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else if (typeof swal === 'function') {
                                swal('Berhasil!', response.message || 'Data karyawan dikembalikan.', 'success');
                            } else {
                                alert(response.message || 'Data karyawan dikembalikan.');
                            }
                            table.ajax.reload(null, false);
                        } else {
                            if (typeof Swal === 'function') {
                                Swal.fire('Gagal!', response.message || 'Gagal mengembalikan data.', 'error');
                            } else {
                                alert(response.message || 'Gagal mengembalikan data.');
                            }
                        }
                    },
                    error: function(xhr) {
                        var errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat mengembalikan data.';
                        if (typeof Swal === 'function') {
                            Swal.fire('Error!', errorMsg, 'error');
                        } else {
                            alert(errorMsg);
                        }
                    }
                });
            };

            if (typeof Swal === 'function') {
                Swal.fire({
                    title: 'Kembalikan Data Karyawan?',
                    html: 'Apakah Anda yakin ingin memulihkan <b>' + nama + '</b> kembali ke daftar aktif?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="icon-undo2 mr-1"></i> Ya, Restore!',
                    cancelButtonText: 'Batal'
                }).then(function(result) {
                    if (result.value || result.isConfirmed) {
                        executeRestore();
                    }
                });
            } else if (typeof swal === 'function') {
                var res = swal({
                    title: 'Kembalikan Data?',
                    text: 'Kembalikan ' + nama + ' ke daftar aktif?',
                    type: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Restore!',
                    cancelButtonText: 'Batal'
                }, function(isConfirm) {
                    if (isConfirm) {
                        executeRestore();
                    }
                });
                if (res && typeof res.then === 'function') {
                    res.then(function(result) {
                        if (result.value || result.isConfirmed) {
                            executeRestore();
                        }
                    });
                }
            } else {
                if (confirm('Kembalikan data ' + nama + ' ke daftar aktif?')) {
                    executeRestore();
                }
            }
        });
    });
</script>
@endsection
