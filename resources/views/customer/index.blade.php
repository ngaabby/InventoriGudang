@extends('layouts.app')

@include('customer.create')
@include('customer.edit')

@section('content')
    <div class="section-header">
        <h1>Data Pelanggan Perkampungan & Limit Kredit (Kasbon)</h1>
        <div class="ml-auto">
            <a href="javascript:void(0)" class="btn btn-primary" id="button_tambah_customer"><i class="fa fa-plus"></i> Tambah Pelanggan</a>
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
                                    <th>Nama Warung / Pelanggan</th>
                                    <th>Alamat Perkampungan</th>
                                    <th>No. Telepon</th>
                                    <th>Limit Piutang</th>
                                    <th>Saldo Kasbon</th>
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
        function fmtRp(v) { return 'Rp ' + Math.round(parseFloat(v) || 0).toLocaleString('id-ID'); }

        function loadCustomerTable() {
            $.get("/customer/get-data", function(response) {
                let counter = 1;
                let table = $('#table_id').DataTable();
                table.clear();
                $.each(response.data, function(key, value) {
                    let limit = parseFloat(value.limit_piutang) || 0;
                    let saldo = parseFloat(value.saldo_piutang) || 0;
                    let badge = (limit > 0 && saldo >= limit) ? '<span class="badge badge-danger">LIMIT PENUH</span>' : '';
                    let row = `
                    <tr id="index_${value.id}">
                        <td>${counter++}</td>
                        <td><strong>${value.kode_pelanggan || 'PLG-' + value.id}</strong></td>
                        <td><strong>${value.customer}</strong><br><small class="text-muted">${value.kategori_pelanggan || 'Warung'}</small></td>
                        <td>${value.alamat_perkampungan || '-'}</td>
                        <td>${value.nomor_telepon || '-'}</td>
                        <td>${fmtRp(limit)}</td>
                        <td class="${saldo > 0 ? 'text-danger font-weight-bold' : 'text-success'}">${fmtRp(saldo)} ${badge}</td>
                        <td>
                            <a href="javascript:void(0)" class="btn btn-icon btn-warning btn-sm mb-1 button_edit_customer" data-id="${value.id}"><i class="far fa-edit"></i></a>
                            <a href="javascript:void(0)" class="btn btn-icon btn-danger btn-sm mb-1 button_hapus_customer" data-id="${value.id}"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>`;
                    table.row.add($(row));
                });
                table.draw(false);
            });
        }

        $(document).ready(function() {
            $('#table_id').DataTable({ paging: true });
            loadCustomerTable();

            $('body').on('click', '#button_tambah_customer', function() {
                $('#modal_tambah_customer').modal('show');
            });

            $('#store').click(function(e) {
                e.preventDefault();
                let formData = new FormData();
                formData.append('customer', $('#customer').val());
                formData.append('kategori_pelanggan', $('#kategori_pelanggan').val());
                formData.append('alamat_perkampungan', $('#alamat_perkampungan').val());
                formData.append('nomor_telepon', $('#nomor_telepon').val());
                formData.append('limit_piutang', $('#limit_piutang').val() || 0);
                formData.append('_token', $("meta[name='csrf-token']").attr("content"));

                $.ajax({
                    url: '/customer',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#customer, #alamat_perkampungan, #nomor_telepon').val('');
                        $('#limit_piutang').val('1000000');
                        $('#modal_tambah_customer').modal('hide');
                        loadCustomerTable();
                    },
                    error: function(error) {
                        if (error.responseJSON?.customer) $('#alert-customer').removeClass('d-none').html(error.responseJSON.customer[0]);
                        if (error.responseJSON?.nomor_telepon) $('#alert-nomor_telepon').removeClass('d-none').html(error.responseJSON.nomor_telepon[0]);
                    }
                });
            });

            $('body').on('click', '.button_edit_customer', function() {
                let id = $(this).data('id');
                $.get(`/customer/${id}/edit`, function(response) {
                    $('#customer_id').val(response.data.id);
                    $('#edit_customer').val(response.data.customer);
                    $('#edit_kategori_pelanggan').val(response.data.kategori_pelanggan || 'Warung Sembako');
                    $('#edit_alamat_perkampungan').val(response.data.alamat_perkampungan || '');
                    $('#edit_nomor_telepon').val(response.data.nomor_telepon);
                    $('#edit_limit_piutang').val(response.data.limit_piutang || 0);
                    $('#modal_edit_customer').modal('show');
                });
            });

            $('#update').click(function(e) {
                e.preventDefault();
                let id = $('#customer_id').val();
                let formData = new FormData();
                formData.append('customer', $('#edit_customer').val());
                formData.append('kategori_pelanggan', $('#edit_kategori_pelanggan').val());
                formData.append('alamat_perkampungan', $('#edit_alamat_perkampungan').val());
                formData.append('nomor_telepon', $('#edit_nomor_telepon').val());
                formData.append('limit_piutang', $('#edit_limit_piutang').val() || 0);
                formData.append('_token', $("meta[name='csrf-token']").attr('content'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: `/customer/${id}`,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#modal_edit_customer').modal('hide');
                        loadCustomerTable();
                    }
                });
            });

            $('body').on('click', '.button_hapus_customer', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Pelanggan?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/customer/${id}`,
                            type: "DELETE",
                            data: { "_token": $("meta[name='csrf-token']").attr("content") },
                            success: function(response) {
                                Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                                loadCustomerTable();
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
