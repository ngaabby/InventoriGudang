@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Gudang Batch FIFO, Sortasi Susut & Stock Opname</h1>
    <div class="ml-auto">
        <a href="{{ route('dispatch.index') }}" class="btn btn-primary"><i class="fas fa-truck"></i> Handover / Dispatch Armada</a>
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

@if($warningBatches->count() > 0)
<div class="alert alert-warning alert-has-icon">
    <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
    <div class="alert-body">
        <div class="alert-title">Peringatan State Event: {{ $warningBatches->count() }} Batch Mendekati Batas Susut / Stok Menipis!</div>
        Batch berusia > {{ $batasHari }} hari atau sisa stok menipis harus segera diprioritaskan distribusinya (FIFO) atau dilakukan sortasi ulang:
        @foreach($warningBatches as $wb)
            <span class="badge badge-danger ml-1">{{ $wb->kode_batch }} ({{ $wb->barang?->nama_barang }} — Umur {{ $wb->umur_hari }} hari, Sisa {{ number_format($wb->sisa_berat_kg, 2) }} kg)</span>
        @endforeach
    </div>
</div>
@endif

<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-boxes"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Batch Aktif (FIFO)</h4></div>
                <div class="card-body">{{ $summary['aktif_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-balance-scale"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Sisa Stok Gudang</h4></div>
                <div class="card-body">{{ number_format($summary['total_stok_kg'], 2) }} kg</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-exclamation-circle"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Susut & Busuk</h4></div>
                <div class="card-body">{{ number_format($summary['total_susut_kg'], 2) }} kg</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-chart-line"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Nilai Kerugian Susut (HPP)</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['nilai_kerugian'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Daftar Batch Persediaan (Urutan Prioritas FIFO — Masuk Terdahulu di Atas)</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_batch">
                <thead>
                    <tr>
                        <th>Prioritas</th>
                        <th>Kode Batch</th>
                        <th>Komoditas & Grade</th>
                        <th>Tgl Masuk / Umur</th>
                        <th>Berat Awal</th>
                        <th>Sisa Stok</th>
                        <th>Susut / Busuk</th>
                        <th>HPP / Kg</th>
                        <th>Status</th>
                        <th>Aksi Gudang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batches as $idx => $b)
                    <tr class="{{ $b->is_warning_susut ? 'table-warning' : '' }}">
                        <td>
                            @if($b->sisa_berat_kg > 0)
                                <span class="badge badge-{{ $idx === 0 ? 'danger' : 'info' }}">#{{ $idx + 1 }} FIFO</span>
                            @else
                                <span class="badge badge-secondary">Selesai</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $b->kode_batch }}</strong><br>
                            <small class="text-muted">{{ $b->supplier?->supplier ?? '-' }}</small>
                        </td>
                        <td>
                            <strong>{{ $b->barang?->nama_barang }}</strong><br>
                            <span class="badge badge-light border">Grade {{ $b->grade }}</span>
                        </td>
                        <td>
                            {{ $b->tgl_masuk->format('d/m/Y') }}<br>
                            <span class="badge badge-{{ $b->umur_hari > $batasHari && $b->sisa_berat_kg > 0 ? 'danger' : 'light' }}">
                                {{ $b->umur_hari }} hari
                            </span>
                        </td>
                        <td>{{ number_format($b->berat_awal_kg, 2) }} kg</td>
                        <td><strong>{{ number_format($b->sisa_berat_kg, 2) }} kg</strong></td>
                        <td>
                            <small>Kering: {{ number_format($b->total_susut_kering_kg, 2) }} kg</small><br>
                            <small class="text-danger">Busuk: {{ number_format($b->total_busuk_kg, 2) }} kg</small>
                        </td>
                        <td>Rp {{ number_format($b->harga_beli_per_kg, 0, ',', '.') }}</td>
                        <td>
                            @if($b->is_warning_susut)
                                <span class="badge badge-danger">Prioritas Susut</span>
                            @else
                                <span class="badge badge-{{ $b->status === 'Aktif' ? 'success' : ($b->status === 'Menipis' ? 'warning' : 'secondary') }}">
                                    {{ $b->status }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($b->sisa_berat_kg > 0)
                                <button class="btn btn-sm btn-warning mb-1 btn-susut"
                                    data-id="{{ $b->id }}"
                                    data-kode="{{ $b->kode_batch }}"
                                    data-barang="{{ $b->barang?->nama_barang }}"
                                    data-sisa="{{ $b->sisa_berat_kg }}"
                                    data-hpp="{{ $b->harga_beli_per_kg }}"
                                    data-toggle="modal" data-target="#modalSusut">
                                    <i class="fas fa-minus-circle"></i> Susut/Busuk
                                </button>
                                <button class="btn btn-sm btn-info mb-1 btn-opname"
                                    data-id="{{ $b->id }}"
                                    data-kode="{{ $b->kode_batch }}"
                                    data-barang="{{ $b->barang?->nama_barang }}"
                                    data-sisa="{{ $b->sisa_berat_kg }}"
                                    data-toggle="modal" data-target="#modalOpname">
                                    <i class="fas fa-clipboard-check"></i> Opname
                                </button>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Riwayat Pencatatan Susut Bobot, Waste Mark-Down & Stock Opname</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="table_susut">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Batch</th>
                        <th>Komoditas</th>
                        <th>Jenis</th>
                        <th>Selisih / Berat (kg)</th>
                        <th>Kerugian HPP (Rp)</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayatSusut as $s)
                    <tr>
                        <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td><strong>{{ $s->batchStok?->kode_batch }}</strong></td>
                        <td>{{ $s->batchStok?->barang?->nama_barang }}</td>
                        <td>
                            <span class="badge badge-{{ $s->jenis === 'Barang Busuk' ? 'danger' : ($s->jenis === 'Susut Kering' ? 'warning' : 'info') }}">
                                {{ $s->jenis }}
                            </span>
                        </td>
                        <td>{{ number_format($s->berat_kg, 2) }} kg</td>
                        <td class="text-danger">Rp {{ number_format($s->nilai_kerugian_hpp, 0, ',', '.') }}</td>
                        <td>{{ $s->keterangan ?: '-' }}</td>
                        <td>{{ $s->user?->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat Susut / Waste -->
<div class="modal fade" id="modalSusut" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formSusut" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Catat Susut Kering / Barang Busuk (Waste)</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border">
                        Batch: <strong id="susut_kode"></strong> (<span id="susut_barang"></span>)<br>
                        Sisa Stok Saat Ini: <strong id="susut_sisa"></strong> kg | HPP: <strong id="susut_hpp_text"></strong>/kg
                    </div>
                    <div class="form-group">
                        <label>Tanggal Sortasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-control" required>
                            <option value="Susut Kering">Susut Kering (Penyusutan Kadar Air Alami)</option>
                            <option value="Barang Busuk">Barang Busuk / Afkir (Waste Mark-Down)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Berat Susut / Busuk (kg) — presisi 0.01 kg <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="berat_kg" id="susut_berat" class="form-control" required>
                        <small class="text-danger font-weight-bold" id="susut_loss_preview"></small>
                    </div>
                    <div class="form-group">
                        <label>Keterangan Sortasi</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Hasil timbang ulang sortasi gudang..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan & Bebankan ke HPP</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Stock Opname -->
<div class="modal fade" id="modalOpname" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formOpname" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Stock Opname Berkala (Fisik vs Sistem)</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border">
                        Batch: <strong id="opname_kode"></strong> (<span id="opname_barang"></span>)<br>
                        Stok Tercatat di Sistem: <strong id="opname_sisa"></strong> kg
                    </div>
                    <div class="form-group">
                        <label>Tanggal Opname <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Berat Fisik Aktual di Gudang (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="berat_fisik_kg" id="opname_fisik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Catatan Stock Opname</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Stock opname mingguan / bulanan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan Penyesuaian Opname</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_batch').DataTable({ order: [] });
    $('#table_susut').DataTable({ order: [] });

    let currentHpp = 0;
    $('.btn-susut').on('click', function() {
        let id = $(this).data('id');
        currentHpp = parseFloat($(this).data('hpp')) || 0;
        let sisa = parseFloat($(this).data('sisa')) || 0;
        $('#formSusut').attr('action', '/batch-stok/' + id + '/susut');
        $('#susut_kode').text($(this).data('kode'));
        $('#susut_barang').text($(this).data('barang'));
        $('#susut_sisa').text(sisa.toFixed(2));
        $('#susut_hpp_text').text('Rp ' + Math.round(currentHpp).toLocaleString('id-ID'));
        $('#susut_berat').attr('max', sisa).val('');
        $('#susut_loss_preview').text('');
    });

    $('#susut_berat').on('input', function() {
        let kg = parseFloat($(this).val()) || 0;
        let loss = kg * currentHpp;
        $('#susut_loss_preview').text('Estimasi Beban Kerugian HPP: Rp ' + Math.round(loss).toLocaleString('id-ID'));
    });

    $('.btn-opname').on('click', function() {
        let id = $(this).data('id');
        let sisa = parseFloat($(this).data('sisa')) || 0;
        $('#formOpname').attr('action', '/batch-stok/' + id + '/opname');
        $('#opname_kode').text($(this).data('kode'));
        $('#opname_barang').text($(this).data('barang'));
        $('#opname_sisa').text(sisa.toFixed(2));
        $('#opname_fisik').val(sisa.toFixed(2));
    });
});
</script>
@endpush
