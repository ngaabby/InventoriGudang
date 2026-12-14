@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Jurnal Keuangan & Arus Kas (Financial Ledger)</h1>
    <div class="ml-auto">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahJurnal">
            <i class="fas fa-plus"></i> Catat Jurnal / OpEx Manual
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-arrow-down"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Kas Masuk</h4></div>
                <div class="card-body" style="font-size:16px">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-arrow-up"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Kas Keluar & Beban</h4></div>
                <div class="card-body" style="font-size:16px">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-wallet"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Net Arus Kas</h4></div>
                <div class="card-body" style="font-size:16px">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Buku Besar Transaksi Keuangan</h4>
        <div class="card-header-action">
            <form method="GET" class="form-inline">
                <select name="kategori" class="form-control form-control-sm mr-2">
                    <option value="">Semua Kategori</option>
                    <option value="Masuk" {{ request('kategori') == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="Keluar" {{ request('kategori') == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
                <input type="date" name="dari" class="form-control form-control-sm mr-2" value="{{ request('dari') }}">
                <input type="date" name="sampai" class="form-control form-control-sm mr-2" value="{{ request('sampai') }}">
                <button class="btn btn-sm btn-primary">Filter</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_jurnal">
                <thead>
                    <tr>
                        <th>Kode Jurnal</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Jenis Akun</th>
                        <th>Referensi</th>
                        <th>Keterangan</th>
                        <th>Nominal (Rp)</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jurnals as $j)
                    <tr>
                        <td><strong>{{ $j->kode_jurnal }}</strong></td>
                        <td>{{ $j->tanggal->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ $j->kategori === 'Masuk' ? 'success' : 'danger' }}">{{ $j->kategori }}</span>
                        </td>
                        <td>{{ $j->jenis_akun }}</td>
                        <td><code>{{ $j->referensi_kode ?: '-' }}</code></td>
                        <td>{{ $j->keterangan }}</td>
                        <td class="font-weight-bold text-{{ $j->kategori === 'Masuk' ? 'success' : 'danger' }}">
                            {{ $j->kategori === 'Masuk' ? '+' : '-' }} Rp {{ number_format($j->nominal, 0, ',', '.') }}
                        </td>
                        <td>{{ $j->user?->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Jurnal Manual -->
<div class="modal fade" id="modalTambahJurnal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('jurnal-keuangan.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Catat Jurnal Keuangan / OpEx Manual</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group">
                            <label>Kategori *</label>
                            <select name="kategori" class="form-control" required>
                                <option value="Keluar">Keluar (Beban / Biaya)</option>
                                <option value="Masuk">Masuk (Pemasukan)</option>
                            </select>
                        </div>
                        <div class="col-6 form-group">
                            <label>Jenis Akun *</label>
                            <select name="jenis_akun" class="form-control" required>
                                <option value="Biaya Operasional (OpEx)">Biaya Operasional (OpEx)</option>
                                <option value="Beban Gaji (Payroll)">Beban Gaji (Payroll)</option>
                                <option value="Pembelian Komoditas">Pembelian Komoditas</option>
                                <option value="Penjualan Tunai">Penjualan Tunai</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nominal (Rp) *</label>
                        <input type="number" min="1" step="500" name="nominal" class="form-control" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Keterangan *</label>
                        <textarea name="keterangan" class="form-control" rows="2" required placeholder="Contoh: Listrik gudang utama, servis armada..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Jurnal</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() { $('#table_jurnal').DataTable({ order: [] }); });
</script>
@endpush
