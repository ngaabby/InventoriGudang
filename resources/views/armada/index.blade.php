@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Manajemen Armada (Fleet Management)</h1>
    <div class="ml-auto">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahArmada">
            <i class="fas fa-plus"></i> Tambah Armada
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="card">
    <div class="card-header"><h4>Daftar Kendaraan Distribusi Keliling</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_armada">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Kapasitas (kg)</th>
                        <th>Masa Berlaku STNK / KIR</th>
                        <th>BBM (km/L)</th>
                        <th>Total Ritase</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($armadas as $a)
                    @php
                        $kirWarning = $a->tgl_kir && $a->tgl_kir->diffInDays(now(), false) > -30;
                        $stnkWarning = $a->tgl_stnk && $a->tgl_stnk->diffInDays(now(), false) > -30;
                    @endphp
                    <tr>
                        <td><strong>{{ $a->kode_armada }}</strong></td>
                        <td><span class="badge badge-dark">{{ $a->plat_nomor }}</span></td>
                        <td>{{ str_replace('_', ' ', $a->jenis_kendaraan) }}</td>
                        <td>{{ number_format($a->kapasitas_kg, 2) }} kg</td>
                        <td>
                            STNK: <span class="{{ $stnkWarning ? 'text-danger font-weight-bold' : '' }}">{{ $a->tgl_stnk ? $a->tgl_stnk->format('d/m/Y') : '-' }}</span><br>
                            KIR: <span class="{{ $kirWarning ? 'text-danger font-weight-bold' : '' }}">{{ $a->tgl_kir ? $a->tgl_kir->format('d/m/Y') : '-' }}</span>
                            @if($kirWarning || $stnkWarning)
                                <span class="badge badge-warning">Segera Perpanjang</span>
                            @endif
                        </td>
                        <td>{{ $a->konsumsi_bbm_km_l ? number_format($a->konsumsi_bbm_km_l, 1) . ' km/L' : '-' }}</td>
                        <td><span class="badge badge-info">{{ $a->pengeluaran_gudangs_count }} rit</span></td>
                        <td>
                            <span class="badge badge-{{ $a->status === 'Tersedia' ? 'success' : ($a->status === 'Beroperasi' ? 'primary' : 'danger') }}">
                                {{ $a->status }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning btn-edit-armada"
                                data-armada='@json($a)'
                                data-toggle="modal" data-target="#modalEditArmada">
                                <i class="far fa-edit"></i>
                            </button>
                            <form action="{{ route('armada.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus armada ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Armada -->
<div class="modal fade" id="modalTambahArmada" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('armada.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Armada Baru</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Plat Nomor <span class="text-danger">*</span></label>
                            <input type="text" name="plat_nomor" class="form-control" required placeholder="BK 8899 ET">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jenis Kendaraan <span class="text-danger">*</span></label>
                            <select name="jenis_kendaraan" class="form-control" required>
                                <option value="Pikap">Pikap</option>
                                <option value="Truk_Engkel">Truk Engkel</option>
                                <option value="Motor_Gandeng">Motor Gandeng</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kapasitas Muatan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="kapasitas_kg" class="form-control" required placeholder="1200.00">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Konsumsi BBM (km/L)</label>
                            <input type="number" step="0.1" name="konsumsi_bbm_km_l" class="form-control" placeholder="10.5">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Masa Berlaku STNK</label>
                            <input type="date" name="tgl_stnk" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Masa Berlaku KIR</label>
                            <input type="date" name="tgl_kir" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Beroperasi">Beroperasi</option>
                            <option value="Perawatan">Perawatan</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Armada</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Armada -->
<div class="modal fade" id="modalEditArmada" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formEditArmada" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Armada</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Plat Nomor</label>
                            <input type="text" name="plat_nomor" id="e_plat_nomor" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" id="e_jenis_kendaraan" class="form-control" required>
                                <option value="Pikap">Pikap</option>
                                <option value="Truk_Engkel">Truk Engkel</option>
                                <option value="Motor_Gandeng">Motor Gandeng</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kapasitas (kg)</label>
                            <input type="number" step="0.01" name="kapasitas_kg" id="e_kapasitas_kg" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>BBM (km/L)</label>
                            <input type="number" step="0.1" name="konsumsi_bbm_km_l" id="e_konsumsi_bbm" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tgl STNK</label>
                            <input type="date" name="tgl_stnk" id="e_tgl_stnk" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tgl KIR</label>
                            <input type="date" name="tgl_kir" id="e_tgl_kir" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="e_status" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Beroperasi">Beroperasi</option>
                            <option value="Perawatan">Perawatan</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan</label>
                        <textarea name="catatan" id="e_catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Armada</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_armada').DataTable();

    $('.btn-edit-armada').on('click', function() {
        let a = $(this).data('armada');
        $('#formEditArmada').attr('action', '/armada/' + a.id);
        $('#e_plat_nomor').val(a.plat_nomor);
        $('#e_jenis_kendaraan').val(a.jenis_kendaraan);
        $('#e_kapasitas_kg').val(a.kapasitas_kg);
        $('#e_konsumsi_bbm').val(a.konsumsi_bbm_km_l);
        $('#e_tgl_stnk').val(a.tgl_stnk ? a.tgl_stnk.substring(0, 10) : '');
        $('#e_tgl_kir').val(a.tgl_kir ? a.tgl_kir.substring(0, 10) : '');
        $('#e_status').val(a.status);
        $('#e_catatan').val(a.catatan);
    });
});
</script>
@endpush
