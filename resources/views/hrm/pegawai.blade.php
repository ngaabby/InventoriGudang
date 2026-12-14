@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Manajemen Data Pegawai (HRM)</h1>
    <div class="ml-auto">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahPegawai">
            <i class="fas fa-user-plus"></i> Tambah Pegawai
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card">
    <div class="card-header"><h4>Daftar Karyawan, Hak Akses & Komponen Kompensasi</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_pegawai">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama & Email</th>
                        <th>Peran (RBAC)</th>
                        <th>No HP / Identitas</th>
                        <th>Gaji Pokok</th>
                        <th>Premi Rit / Insentif Kg</th>
                        <th>Kasbon Karyawan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawais as $p)
                    <tr>
                        <td><strong>{{ $p->kode_pegawai ?? 'PGW-'.$p->id }}</strong></td>
                        <td>
                            <strong>{{ $p->name }}</strong><br>
                            <small class="text-muted">{{ $p->email }}</small>
                        </td>
                        <td><span class="badge badge-primary text-uppercase">{{ $p->role?->role ?? '-' }}</span></td>
                        <td>
                            {{ $p->no_hp ?: '-' }}<br>
                            <small class="text-muted">{{ $p->dokumen_identitas ?: '-' }}</small>
                        </td>
                        <td>Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                        <td>
                            <small>Ritase: Rp {{ number_format($p->premi_per_ritase, 0, ',', '.') }}</small><br>
                            <small>Per Kg: Rp {{ number_format($p->insentif_per_kg, 0, ',', '.') }}</small>
                        </td>
                        <td class="{{ $p->kasbon_karyawan > 0 ? 'text-danger font-weight-bold' : '' }}">
                            Rp {{ number_format($p->kasbon_karyawan, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $p->status_aktif ? 'success' : 'secondary' }}">
                                {{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning btn-edit-pgw"
                                data-pgw='@json($p)'
                                data-toggle="modal" data-target="#modalEditPegawai">
                                <i class="far fa-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pegawai -->
<div class="modal fade" id="modalTambahPegawai" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('hrm.pegawai.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pegawai Baru</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Nama Lengkap *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6 form-group"><label>Email Login *</label><input type="email" name="email" class="form-control" required></div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group"><label>Password Awal *</label><input type="password" name="password" class="form-control" value="1234" required></div>
                        <div class="col-md-4 form-group">
                            <label>Peran / Role *</label>
                            <select name="role_id" class="form-control" required>
                                @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->role }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Status Kerja</label>
                            <select name="status_aktif" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>No HP *</label><input type="text" name="no_hp" class="form-control" required></div>
                        <div class="col-md-6 form-group"><label>Dokumen Identitas (KTP/SIM)</label><input type="text" name="dokumen_identitas" class="form-control" placeholder="KTP-... / SIM-B1-..."></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group"><label>Gaji Pokok (Rp) *</label><input type="number" name="gaji_pokok" class="form-control" value="3000000" required></div>
                        <div class="col-md-3 form-group"><label>Premi / Ritase (Rp)</label><input type="number" name="premi_per_ritase" class="form-control" value="50000"></div>
                        <div class="col-md-3 form-group"><label>Insentif / Kg (Rp)</label><input type="number" name="insentif_per_kg" class="form-control" value="200"></div>
                        <div class="col-md-3 form-group"><label>Kasbon Awal (Rp)</label><input type="number" name="kasbon_karyawan" class="form-control" value="0"></div>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pegawai</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pegawai -->
<div class="modal fade" id="modalEditPegawai" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="formEditPegawai" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profil & Kompensasi Pegawai</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Nama Lengkap</label><input type="text" name="name" id="ep_name" class="form-control" required></div>
                        <div class="col-md-3 form-group">
                            <label>Peran / Role</label>
                            <select name="role_id" id="ep_role_id" class="form-control" required>
                                @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->role }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Status</label>
                            <select name="status_aktif" id="ep_status" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>No HP</label><input type="text" name="no_hp" id="ep_no_hp" class="form-control"></div>
                        <div class="col-md-6 form-group"><label>Dokumen Identitas (KTP/SIM)</label><input type="text" name="dokumen_identitas" id="ep_dokumen" class="form-control"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group"><label>Gaji Pokok (Rp)</label><input type="number" name="gaji_pokok" id="ep_gaji" class="form-control" required></div>
                        <div class="col-md-3 form-group"><label>Premi / Ritase</label><input type="number" name="premi_per_ritase" id="ep_premi" class="form-control"></div>
                        <div class="col-md-3 form-group"><label>Insentif / Kg</label><input type="number" name="insentif_per_kg" id="ep_insentif" class="form-control"></div>
                        <div class="col-md-3 form-group"><label>Kasbon Karyawan</label><input type="number" name="kasbon_karyawan" id="ep_kasbon" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Pegawai</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_pegawai').DataTable();
    $('.btn-edit-pgw').on('click', function() {
        let p = $(this).data('pgw');
        $('#formEditPegawai').attr('action', '/hrm/pegawai/' + p.id);
        $('#ep_name').val(p.name);
        $('#ep_role_id').val(p.role_id);
        $('#ep_status').val(p.status_aktif ? 1 : 0);
        $('#ep_no_hp').val(p.no_hp);
        $('#ep_dokumen').val(p.dokumen_identitas);
        $('#ep_gaji').val(p.gaji_pokok);
        $('#ep_premi').val(p.premi_per_ritase);
        $('#ep_insentif').val(p.insentif_per_kg);
        $('#ep_kasbon').val(p.kasbon_karyawan);
    });
});
</script>
@endpush
