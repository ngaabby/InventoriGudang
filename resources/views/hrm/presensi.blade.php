@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Presensi Harian & Jadwal Penugasan Rute Armada</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h4>Input / Update Presensi & Rute Harian</h4></div>
            <div class="card-body">
                <form action="{{ route('hrm.presensi.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" required>
                    </div>
                    <div class="form-group">
                        <label>Pegawai *</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($pegawais as $pgw)
                                <option value="{{ $pgw->id }}">{{ $pgw->name }} ({{ $pgw->role?->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-4 form-group">
                            <label>Status *</label>
                            <select name="status" class="form-control" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Alpha">Alpha</option>
                            </select>
                        </div>
                        <div class="col-4 form-group">
                            <label>Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control" value="06:00">
                        </div>
                        <div class="col-4 form-group">
                            <label>Jam Keluar</label>
                            <input type="time" name="jam_keluar" class="form-control" value="17:00">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Penugasan Armada (Opsional untuk Driver)</label>
                        <select name="armada_id" class="form-control">
                            <option value="">-- Tidak Ditugaskan Armada --</option>
                            @foreach($armadas as $a)
                                <option value="{{ $a->id }}">{{ $a->plat_nomor }} ({{ str_replace('_', ' ', $a->jenis_kendaraan) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Rute / Lokasi Tugas</label>
                        <input type="text" name="rute_tugas" class="form-control" placeholder="Contoh: Desa Namo Rambe / Gudang Utama">
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Simpan Presensi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h4>Rekap Presensi & Jadwal Rute ({{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }})</h4>
                <div class="card-header-action">
                    <form method="GET" class="form-inline">
                        <input type="date" name="tanggal" class="form-control form-control-sm mr-2" value="{{ $tanggal }}">
                        <button class="btn btn-sm btn-primary">Lihat</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th>Pegawai</th>
                                <th>Status</th>
                                <th>Masuk - Keluar</th>
                                <th>Rute & Armada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pegawais as $pgw)
                            @php $pr = $presensis->get($pgw->id); @endphp
                            <tr>
                                <td><strong>{{ $pgw->name }}</strong><br><small class="text-muted">{{ $pgw->role?->role }}</small></td>
                                <td>
                                    @if($pr)
                                        <span class="badge badge-{{ $pr->status === 'Hadir' ? 'success' : ($pr->status === 'Alpha' ? 'danger' : 'warning') }}">{{ $pr->status }}</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Absen</span>
                                    @endif
                                </td>
                                <td>{{ $pr ? ($pr->jam_masuk . ' - ' . ($pr->jam_keluar ?? '...')) : '-' }}</td>
                                <td>
                                    {{ $pr?->rute_tugas ?? '-' }}
                                    @if($pr?->armada)
                                        <br><span class="badge badge-dark">{{ $pr->armada->plat_nomor }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
