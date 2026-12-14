@extends('layouts.app')

@include('barang.create')
@include('barang.edit')
@include('barang.show')

@section('content')
    <div class="section-header">
        <h1>Master Komoditas Bawang &amp; Rempah</h1>
        <div class="ml-auto">
            <a href="javascript:void(0)" class="btn btn-primary" id="button_tambah_barang"><i class="fa fa-plus"></i> Tambah Komoditas</a>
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
                                    <th>Gambar</th>
                                    <th>Kode &amp; Komoditas</th>
                                    <th>Jenis</th>
                                    <th>Stok (kg)</th>
                                    <th>Toleransi Susut</th>
                                    <th>Harga Jual Default</th>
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
        function renderBarangImg(gambar) {
            if (gambar && gambar !== 'null') {
                return `<img src="/storage/${gambar}" alt="Komoditas" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">`;
            }
            return `<div class="bg-light border d-flex align-items-center justify-content-center text-primary" style="width:64px;height:64px;border-radius:8px;"><i class="fas fa-seedling fa-2x"></i></div>`;
        }

        function loadBarangTable() {
            $.get("/barang/get-data", function(response) {
                let counter = 1;
                let table = $('#table_id').DataTable();
                table.clear();
                $.each(response.data, function(key, value) {
                    let stokNum = parseFloat(value.stok) || 0;
                    let minNum = parseFloat(value.stok_minimum) || 0;
                    let satuan = value.satuan ? value.satuan.satuan : 'Kg';
                    let jenis = value.jenis ? value.jenis.jenis_barang : '-';
                    let badgeCls = stokNum <= minNum ? 'badge-danger' : 'badge-success';
                    let harga = Math.round(parseFloat(value.harga_jual_default) || 0).toLocaleString('id-ID');
                    let row = `
                    <tr id="index_${value.id}">
                        <td>${counter++}</td>
                        <td>${renderBarangImg(value.gambar)}</td>
                        <td><strong>${value.nama_barang}</strong><br><small class="text-muted">${value.kode_barang || 'KMD-' + value.id}</small></td>
                        <td><span class="badge badge-light border">${jenis}</span></td>
                        <td><span class="badge ${badgeCls}">${stokNum.toFixed(2)} ${satuan}</span><br><small class="text-muted">Min: ${minNum.toFixed(2)}</small></td>
                        <td>${parseFloat(value.toleransi_susut_persen || 2).toFixed(2)}%</td>
                        <td>Rp ${harga}</td>
                        <td>
                            <a href="javascript:void(0)" class="btn btn-icon btn-success btn-sm mb-1 button_detail_barang" data-id="${value.id}"><i class="far fa-eye"></i></a>
                            <a href="javascript:void(0)" class="btn btn-icon btn-warning btn-sm mb-1 button_edit_barang" data-id="${value.id}"><i class="far fa-edit"></i></a>
                            <a href="javascript:void(0)" class="btn btn-icon btn-danger btn-sm mb-1 button_hapus_barang" data-id="${value.id}"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>`;
                    table.row.add($(row));
                });
                table.draw(false);
            });
        }

        $(document).ready(function() {
            $('#table_id').DataTable({ paging: true });
            loadBarangTable();

            $('body').on('click', '#button_tambah_barang', function() {
                $('#modal_tambah_barang').modal('show');
            });

            $('#store').click(function(e) {
                e.preventDefault();
                let formData = new FormData();
                let gambarFile = $('#gambar')[0].files[0];
                if (gambarFile) formData.append('gambar', gambarFile);
                formData.append('nama_barang', $('#nama_barang').val());
                formData.append('stok_minimum', $('#stok_minimum').val());
                formData.append('jenis_id', $('#jenis_id').val());
                formData.append('satuan_id', $('#satuan_id').val());
                formData.append('deskripsi', $('#deskripsi').val());
                formData.append('_token', $("meta[name='csrf-token']").attr("content"));

                $.ajax({
                    url: '/barang',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#gambar, #nama_barang, #stok_minimum, #deskripsi').val('');
                        $('#modal_tambah_barang').modal('hide');
                        loadBarangTable();
                    },
                    error: function(error) {
                        ['gambar','nama_barang','stok_minimum','jenis_id','satuan_id','deskripsi'].forEach(f => {
                            if (error.responseJSON && error.responseJSON[f]) {
                                $(`#alert-${f}`).removeClass('d-none').addClass('d-block').html(error.responseJSON[f][0]);
                            }
                        });
                    }
                });
            });

            $('body').on('click', '.button_detail_barang', function() {
                $.get(`/barang/${$(this).data('id')}`, function(response) {
                    $('#detail_nama_barang').val(response.data.nama_barang);
                    $('#detail_jenis_id').val(response.data.jenis_id);
                    $('#detail_satuan_id').val(response.data.satuan_id);
                    $('#detail_stok').val(response.data.stok ?? 0);
                    $('#detail_stok_minimum').val(response.data.stok_minimum);
                    $('#detail_deskripsi').val(response.data.deskripsi);
                    $('#detail_gambar_preview').attr('src', response.data.gambar ? '/storage/' + response.data.gambar : '{{ asset("assets/img/avatar/avatar-1.png") }}');
                    $('#modal_detail_barang').modal('show');
                });
            });

            $('body').on('click', '.button_edit_barang', function() {
                $.get(`/barang/${$(this).data('id')}/edit`, function(response) {
                    $('#barang_id').val(response.data.id);
                    $('#edit_gambar').val(null);
                    $('#edit_nama_barang').val(response.data.nama_barang);
                    $('#edit_stok_minimum').val(response.data.stok_minimum);
                    $('#edit_jenis_id').val(response.data.jenis_id);
                    $('#edit_satuan_id').val(response.data.satuan_id);
                    $('#edit_deskripsi').val(response.data.deskripsi);
                    $('#edit_gambar_preview').attr('src', response.data.gambar ? '/storage/' + response.data.gambar : '{{ asset("assets/img/avatar/avatar-1.png") }}');
                    $('#modal_edit_barang').modal('show');
                });
            });

            $('#update').click(function(e) {
                e.preventDefault();
                let id = $('#barang_id').val();
                let formData = new FormData();
                let gambarFile = $('#edit_gambar')[0].files[0];
                if (gambarFile) formData.append('gambar', gambarFile);
                formData.append('nama_barang', $('#edit_nama_barang').val());
                formData.append('stok_minimum', $('#edit_stok_minimum').val());
                formData.append('deskripsi', $('#edit_deskripsi').val());
                formData.append('jenis_id', $('#edit_jenis_id').val());
                formData.append('satuan_id', $('#edit_satuan_id').val());
                formData.append('_token', $("meta[name='csrf-token']").attr("content"));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: `/barang/${id}`,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                        $('#modal_edit_barang').modal('hide');
                        loadBarangTable();
                    }
                });
            });

            $('body').on('click', '.button_hapus_barang', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Komoditas?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/barang/${id}`,
                            type: "DELETE",
                            data: { "_token": $("meta[name='csrf-token']").attr("content") },
                            success: function(response) {
                                Swal.fire({ icon: 'success', title: response.message, timer: 2000 });
                                loadBarangTable();
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
