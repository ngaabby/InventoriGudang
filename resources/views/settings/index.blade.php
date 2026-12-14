@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Kebijakan Owner, Toleransi Susut & Backup Database</h1>
    <div class="ml-auto">
        <form action="{{ route('settings.backup') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success"><i class="fas fa-database"></i> Backup Database Sekarang</button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif

<form action="{{ route('settings.update') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h4>Pengaturan Umum & Kebijakan Batas Susut</h4></div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Usaha Dagang</label>
                        <input type="text" name="nama_usaha" class="form-control" value="{{ $settings['nama_usaha'] }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Gudang Utama</label>
                        <input type="text" name="alamat_usaha" class="form-control" value="{{ $settings['alamat_usaha'] }}" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon (Tercetak di Struk)</label>
                        <input type="text" name="no_telp_usaha" class="form-control" value="{{ $settings['no_telp_usaha'] }}" required>
                    </div>
                    <div class="form-group">
                        <label>Toleransi Susut Jalan Default (%)</label>
                        <input type="number" step="0.1" name="toleransi_susut_jalan_persen" class="form-control" value="{{ $settings['toleransi_susut_jalan_persen'] }}" required>
                        <small class="text-muted">Digunakan pada validasi Neraca Massa Muatan Akhir Hari.</small>
                    </div>
                    <div class="form-group">
                        <label>Batas Peringatan Umur Simpan Batch (Hari)</label>
                        <input type="number" name="batas_umur_batch_hari" class="form-control" value="{{ $settings['batas_umur_batch_hari'] }}" required>
                        <small class="text-muted">State Event: Batch melebihi umur ini ditandai Prioritas FIFO.</small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Simpan Semua Kebijakan</button>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h4>Standar Toleransi Susut Kering & Harga Jual per Komoditas</h4></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Komoditas</th>
                                    <th>Toleransi Susut (%)</th>
                                    <th>Harga Jual Default / Kg (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangs as $b)
                                <tr>
                                    <td><strong>{{ $b->nama_barang }}</strong></td>
                                    <td>
                                        <input type="number" step="0.1" min="0" max="20"
                                            name="komoditas_toleransi[{{ $b->id }}]"
                                            class="form-control form-control-sm"
                                            value="{{ $b->toleransi_susut_persen }}">
                                    </td>
                                    <td>
                                        <input type="number" step="500" min="0"
                                            name="komoditas_harga[{{ $b->id }}]"
                                            class="form-control form-control-sm"
                                            value="{{ $b->harga_jual_default }}">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h4>Riwayat Backup Database Otomatis (Terjadwal 23:59 WIB)</h4></div>
                <div class="card-body">
                    @if(empty($backups))
                        <p class="text-muted mb-0">Belum ada file backup. Klik "Backup Database Sekarang" untuk membuat snapshot instan.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($backups as $bk)
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span><i class="fas fa-file-code text-primary"></i> {{ $bk['name'] }}</span>
                                <small class="text-muted">{{ $bk['size'] }} &bull; {{ $bk['time'] }}</small>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
