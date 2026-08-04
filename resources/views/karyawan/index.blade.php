@extends('layouts.app')

@section('title', 'Data Karyawan - StaffHub Pro')

@section('page_header', 'Data Karyawan')

@section('breadcrumbs')
<span class="breadcrumb-item active">Data Karyawan</span>
@endsection

@section('header_actions')
<div class="header-elements d-none d-md-block">
	<div class="d-flex justify-content-center">
		<a href="{{ route('karyawan.export-excel') }}" class="btn btn-link btn-float text-default"><i class="icon-file-excel text-success"></i><span>Export Excel</span></a>
		<a href="{{ route('karyawan.export-pdf') }}" target="_blank" class="btn btn-link btn-float text-default"><i class="icon-file-pdf text-danger"></i><span>Export PDF</span></a>
		<a href="{{ route('karyawan.create') }}" class="btn btn-link btn-float text-default"><i class="icon-user-plus text-primary"></i><span>Tambah Karyawan</span></a>
	</div>
</div>
@endsection

@section('content')
<div class="card">
	<div class="card-header header-elements-inline bg-white">
		<h5 class="card-title font-weight-semibold">Daftar Karyawan Perusahaan</h5>
		<div class="header-elements">
			<a href="{{ route('karyawan.create') }}" class="btn btn-primary"><i class="icon-plus3 mr-1"></i> Tambah Karyawan</a>
			<a href="{{ route('karyawan.export-excel') }}" class="btn btn-success ml-2"><i class="icon-file-excel mr-1"></i> Excel</a>
			<a href="{{ route('karyawan.export-pdf') }}" target="_blank" class="btn btn-danger ml-2"><i class="icon-file-pdf mr-1"></i> PDF</a>
		</div>
	</div>

	<div class="card-body">
		Kelola data karyawan dengan mudah. Anda dapat menambah, mengubah, menghapus, serta melakukan ekspor data dalam format Excel maupun PDF.
	</div>

	<table class="table datatable-basic table-hover" id="karyawanTable">
		<thead>
			<tr>
				<th>Foto</th>
				<th>NIP</th>
				<th>Nama Karyawan</th>
				<th>Email</th>
				<th>Jabatan</th>
				<th>Departemen</th>
				<th class="text-center" width="160">Aksi</th>
			</tr>
		</thead>
		<tbody>
			<!-- Server-side DataTables -->
		</tbody>
	</table>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var table = $('#karyawanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('karyawan.data') }}",
            columns: [
                { data: 'foto', name: 'foto', orderable: false, searchable: false },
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
                search: '<span>Filter:</span> _INPUT_',
                searchPlaceholder: 'Ketik untuk memfilter...',
                lengthMenu: '<span>Tampilkan:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;' }
            }
        });
    });

    function deleteKaryawan(id) {
        swal({
            title: 'Apakah Anda yakin?',
            text: "Data karyawan akan dihapus secara permanen!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            confirmButtonClass: 'btn btn-danger',
            cancelButtonClass: 'btn btn-light'
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: "{{ url('karyawan') }}/" + id,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if(response.success) {
                            swal({
                                title: 'Berhasil!',
                                text: response.message,
                                type: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#karyawanTable').DataTable().ajax.reload();
                        } else {
                            swal('Gagal!', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        swal('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                    }
                });
            }
        });
    }
</script>
@endsection
