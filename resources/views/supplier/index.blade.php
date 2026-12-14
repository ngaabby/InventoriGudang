@extends('layouts.app')

@include('supplier.create')
@include('supplier.edit')

@section('content')
    <div class="section-header">
        <h1>Data Supplier (Petani, Tengkulak & Pasar Induk)</h1>
        <div class="ml-auto">
            <a href="javascript:void(0)" class="btn btn-primary" id="button_tambah_supplier"><i class="fa fa-plus"></i> Tambah Supplier</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table_id" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Supplier / Petani</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Nomor Telepon</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loadSupplierTable() {
            $.ajax({
                url: "/supplier/get-data",
                type: "GET",
                dataType: 'JSON',
                success: function(response) {
                    let counter = 1;
                    let table = $('#table_id').DataTable();
                    table.clear();
                    $.each(response.data, function(key, value) {
                        let kat = (value.kategori || 'Pasar_Induk').replace('_', ' ');
                        let row = `
                        <tr id="index_${value.id}">
                            <td>${counter++}</td>
                            <td><strong>${value.kode_supplier || 'SUP-' + value.id}</strong></td>
                            <td>${value.supplier}</td>
                            <td><span class="badge badge-info">${kat}</span></td>
                            <td>${value.lokasi || '-'}</td>
                            <td>${value.nomor_telepon || '-'}</td>
                            <td>
                                <a href="javascript:void(0)" class="btn btn-icon btn-warning btn-sm mb-1 button_edit_supplier" data-id="${value.id}"><i class="far fa-edit"></i></a>
                                <a href="javascript:void(0)" class="btn btn-icon btn-danger btn-sm mb-1 button_hapus_supplier" data-id="${value.id}"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>`;
                        table.row.add($(row));
                    });
                    table.draw(false);
                }
            });
        }

        $(document).ready(function() {
            $('#table_id').DataTable({ paging: true });
            loadSupplierTable();

            $('body').on('click', '#button_tambah_supplier', function() {
                $('#modal_tambah_supplier').modal('show');
            });

            $('#store').click(function(e) {
                e.preventDefault();
                let formData = new FormData();
                formData.append('supplier', $('#supplier').val());
                formData.append('kategori', $('#kategori').val());
                formData.append('lokasi', $('#lokasi').val());
                formData.append('nomor_telepon', $('#nomor_telepon').val());
                formData.append('_token', $("meta[name='csrf-token']").attr("content"));

                $.ajax({
                    url: '/supplier',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#supplier, #lokasi, #nomor_telepon').val('');
                        $('#modal_tambah_supplier').modal('hide');
                        loadSupplierTable();
                    },
                    error: function(error) {
                        if (error.responseJSON?.supplier) $('#alert-supplier').removeClass('d-none').html(error.responseJSON.supplier[0]);
                        if (error.responseJSON?.nomor_telepon) $('#alert-nomor_telepon').removeClass('d-none').html(error.responseJSON.nomor_telepon[0]);
                    }
                });
            });

            $('body').on('click', '.button_edit_supplier', function() {
                let id = $(this).data('id');
                $.get(`/supplier/${id}/edit`, function(response) {
                    $('#supplier_id').val(response.data.id);
                    $('#edit_supplier').val(response.data.supplier);
                    $('#edit_kategori').val(response.data.kategori || 'Pasar_Induk');
                    $('#edit_lokasi').val(response.data.lokasi || '');
                    $('#edit_nomor_telepon').val(response.data.nomor_telepon);
                    $('#modal_edit_supplier').modal('show');
                });
            });

            $('#update').click(function(e) {
                e.preventDefault();
                let id = $('#supplier_id').val();
                let formData = new FormData();
                formData.append('supplier', $('#edit_supplier').val());
                formData.append('kategori', $('#edit_kategori').val());
                formData.append('lokasi', $('#edit_lokasi').val());
                formData.append('nomor_telepon', $('#edit_nomor_telepon').val());
                formData.append('_token', $("meta[name='csrf-token']").attr('content'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: `/supplier/${id}`,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#modal_edit_supplier').modal('hide');
                        loadSupplierTable();
                    }
                });
            });

            $('body').on('click', '.button_hapus_supplier', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Supplier?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/supplier/${id}`,
                            type: "DELETE",
                            data: { "_token": $("meta[name='csrf-token']").attr("content") },
                            success: function(response) {
                                Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                                loadSupplierTable();
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
