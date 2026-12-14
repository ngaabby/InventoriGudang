@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Modul Pembelian (Purchasing & Quality Check)</h1>
    <div class="ml-auto">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahPembelian">
            <i class="fas fa-plus"></i> Input PO & Penerimaan Beli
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

<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-shopping-cart"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Transaksi PO</h4></div>
                <div class="card-body">{{ $summary['total_po'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-weight"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Berat Masuk</h4></div>
                <div class="card-body">{{ number_format($summary['total_berat_kg'], 2) }} kg</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-money-bill-wave"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Nilai Beli</h4></div>
                <div class="card-body" style="font-size:16px">Rp {{ number_format($summary['total_nilai'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-file-invoice-dollar"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Sisa Hutang Supplier</h4></div>
                <div class="card-body" style="font-size:16px">Rp {{ number_format($summary['total_hutang'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Riwayat Pengadaan & Generate Batch FIFO</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_pembelian">
                <thead>
                    <tr>
                        <th>Kode PO / Tanggal</th>
                        <th>Kode Batch FIFO</th>
                        <th>Supplier</th>
                        <th>Komoditas & Grade</th>
                        <th>Timbang Nota vs Gudang</th>
                        <th>HPP / Kg</th>
                        <th>Total Bayar</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembelians as $p)
                    <tr>
                        <td>
                            <strong>{{ $p->kode_pembelian }}</strong><br>
                            <small class="text-muted">{{ $p->tanggal_pembelian->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $p->batchStok?->kode_batch ?? '-' }}</span>
                        </td>
                        <td>
                            {{ $p->supplier?->supplier ?? '-' }}<br>
                            <small class="text-muted">{{ str_replace('_', ' ', $p->supplier?->kategori ?? '') }}</small>
                        </td>
                        <td>
                            <strong>{{ $p->barang?->nama_barang ?? '-' }}</strong><br>
                            <span class="badge badge-{{ $p->grade === 'Super' ? 'success' : ($p->grade === 'Medium' ? 'primary' : 'warning') }}">
                                Grade {{ $p->grade }}
                            </span>
                        </td>
                        <td>
                            Nota: {{ number_format($p->berat_nota_kg, 2) }} kg<br>
                            Gudang: <strong>{{ number_format($p->berat_timbang_gudang_kg, 2) }} kg</strong>
                            @if($p->selisih_timbang_kg != 0)
                                <br><small class="text-{{ $p->selisih_timbang_kg < 0 ? 'danger' : 'success' }}">
                                    Selisih: {{ $p->selisih_timbang_kg > 0 ? '+' : '' }}{{ number_format($p->selisih_timbang_kg, 2) }} kg
                                </small>
                            @endif
                        </td>
                        <td>Rp {{ number_format($p->hpp_awal_per_kg, 0, ',', '.') }}</td>
                        <td>
                            <strong>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</strong>
                            @if($p->biaya_angkut_awal > 0)
                                <br><small class="text-muted">Angkut: Rp {{ number_format($p->biaya_angkut_awal, 0, ',', '.') }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $p->status_lunas === 'Lunas' ? 'success' : 'danger' }}">
                                {{ $p->status_bayar }} — {{ $p->status_lunas }}
                            </span>
                            @if($p->sisa_hutang > 0)
                                <br><small class="text-danger font-weight-bold">Sisa: Rp {{ number_format($p->sisa_hutang, 0, ',', '.') }}</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pembelian.print', $p->id) }}" target="_blank" class="btn btn-sm btn-secondary mb-1" title="Cetak Nota PDF">
                                <i class="fas fa-print"></i>
                            </a>
                            @if($p->sisa_hutang > 0 && in_array(auth()->user()?->role?->role, ['superadmin', 'finance', 'purchasing']))
                                <button class="btn btn-sm btn-success mb-1 btn-bayar-hutang"
                                    data-id="{{ $p->id }}"
                                    data-kode="{{ $p->kode_pembelian }}"
                                    data-sisa="{{ $p->sisa_hutang }}"
                                    data-toggle="modal" data-target="#modalBayarHutang">
                                    <i class="fas fa-money-check-alt"></i> Bayar
                                </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pembelian -->
<div class="modal fade" id="modalTambahPembelian" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-truck-loading"></i> Input Purchase Order (PO), QC & Generate Batch FIFO</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Tanggal Kedatangan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pembelian" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Supplier (Petani/Pasar Induk) <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-control" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->supplier }} ({{ str_replace('_', ' ', $s->kategori) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Komoditas <span class="text-danger">*</span></label>
                            <select name="barang_id" class="form-control" required>
                                <option value="">-- Pilih Komoditas --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }} (Stok: {{ number_format($b->stok, 2) }} kg)</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Berat Nota Lapangan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="berat_nota_kg" id="berat_nota_kg" class="form-control calc-po" required placeholder="0.00">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Berat Timbang Gudang (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="berat_timbang_gudang_kg" id="berat_timbang_gudang_kg" class="form-control calc-po" required placeholder="0.00">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Quality Check (Grade) <span class="text-danger">*</span></label>
                            <select name="grade" class="form-control" required>
                                <option value="Super">Grade Super</option>
                                <option value="Medium" selected>Grade Medium</option>
                                <option value="Campur/Reject">Grade Campur/Reject</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Harga Beli per Kg (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="100" min="1" name="harga_beli_per_kg" id="harga_beli_per_kg" class="form-control calc-po" required placeholder="28000">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Biaya Angkut Awal / Inbound Freight (Rp)</label>
                            <input type="number" step="500" min="0" name="biaya_angkut_awal" id="biaya_angkut_awal" class="form-control calc-po" value="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Syarat Bayar <span class="text-danger">*</span></label>
                            <select name="status_bayar" id="status_bayar" class="form-control" required>
                                <option value="Tunai">Tunai (Lunas Langsung)</option>
                                <option value="Tempo">Tempo (Hutang Supplier)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row d-none" id="wrap_dp_tempo">
                        <div class="col-md-6 form-group">
                            <label>Uang Muka / DP Dibayarkan (Rp)</label>
                            <input type="number" step="1000" min="0" name="jumlah_dibayar" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="alert alert-light border">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <small class="text-muted">Selisih Timbang</small>
                                <h6 id="preview_selisih" class="mb-0">0.00 kg</h6>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Estimasi Total Bayar</small>
                                <h6 id="preview_total" class="mb-0 text-primary">Rp 0</h6>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">HPP Awal / Kg (Batch FIFO)</small>
                                <h6 id="preview_hpp" class="mb-0 text-success">Rp 0 / kg</h6>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan QC / Penerimaan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan kondisi barang saat tiba di gudang..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan PO & Generate Batch FIFO</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bayar Hutang Supplier -->
<div class="modal fade" id="modalBayarHutang" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formBayarHutang" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pelunasan Hutang Supplier</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Kode PO: <strong id="hutang_kode"></strong><br>Sisa Hutang: <strong class="text-danger" id="hutang_sisa_text"></strong></p>
                    <div class="form-group">
                        <label>Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="100" min="1" name="nominal_bayar" id="hutang_nominal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Pelunasan tunai / transfer">
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Catat Pelunasan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_pembelian').DataTable({ order: [] });

    $('#status_bayar').on('change', function() {
        if ($(this).val() === 'Tempo') {
            $('#wrap_dp_tempo').removeClass('d-none');
        } else {
            $('#wrap_dp_tempo').addClass('d-none');
        }
    });

    $('.calc-po').on('input', function() {
        let nota = parseFloat($('#berat_nota_kg').val()) || 0;
        let gudang = parseFloat($('#berat_timbang_gudang_kg').val()) || 0;
        let harga = parseFloat($('#harga_beli_per_kg').val()) || 0;
        let angkut = parseFloat($('#biaya_angkut_awal').val()) || 0;

        let selisih = gudang - nota;
        let total = (nota * harga) + angkut;
        let hpp = gudang > 0 ? (total / gudang) : 0;

        $('#preview_selisih').text((selisih >= 0 ? '+' : '') + selisih.toFixed(2) + ' kg');
        $('#preview_total').text('Rp ' + Math.round(total).toLocaleString('id-ID'));
        $('#preview_hpp').text('Rp ' + Math.round(hpp).toLocaleString('id-ID') + ' / kg');
    });

    $('.btn-bayar-hutang').on('click', function() {
        let id = $(this).data('id');
        let kode = $(this).data('kode');
        let sisa = parseFloat($(this).data('sisa'));
        $('#formBayarHutang').attr('action', '/pembelian/' + id + '/bayar-hutang');
        $('#hutang_kode').text(kode);
        $('#hutang_sisa_text').text('Rp ' + Math.round(sisa).toLocaleString('id-ID'));
        $('#hutang_nominal').attr('max', sisa).val(sisa);
    });
});
</script>
@endpush
