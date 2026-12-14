@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Buku Pembantu Hutang Supplier & Piutang Pelanggan (Kasbon)</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-file-invoice-dollar"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Hutang ke Supplier</h4></div>
                <div class="card-body">Rp {{ number_format($totalHutang, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Piutang Pelanggan (Kasbon Warung)</h4></div>
                <div class="card-body">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- PIUTANG PELANGGAN -->
<div class="card">
    <div class="card-header"><h4>Buku Pembantu Piutang Pelanggan & Monitoring Limit Kredit</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_piutang">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Warung / Pelanggan</th>
                        <th>Alamat Perkampungan</th>
                        <th>Limit Kredit</th>
                        <th>Saldo Piutang</th>
                        <th>Utilisasi Limit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($piutangCustomers as $c)
                    @php
                        $pct = $c->limit_piutang > 0 ? min(100, round(($c->saldo_piutang / $c->limit_piutang) * 100)) : 0;
                        $blocked = $c->limit_piutang > 0 && $c->saldo_piutang >= $c->limit_piutang;
                    @endphp
                    <tr class="{{ $blocked ? 'table-danger' : '' }}">
                        <td><strong>{{ $c->kode_pelanggan ?? 'PLG-'.$c->id }}</strong></td>
                        <td>{{ $c->customer }}</td>
                        <td>{{ $c->alamat_perkampungan ?: '-' }}</td>
                        <td>Rp {{ number_format($c->limit_piutang, 0, ',', '.') }}</td>
                        <td class="font-weight-bold text-{{ $c->saldo_piutang > 0 ? 'danger' : 'success' }}">
                            Rp {{ number_format($c->saldo_piutang, 0, ',', '.') }}
                        </td>
                        <td style="min-width:140px">
                            <div class="progress" style="height:10px">
                                <div class="progress-bar bg-{{ $pct >= 100 ? 'danger' : ($pct >= 75 ? 'warning' : 'success') }}" style="width: {{ $pct }}%"></div>
                            </div>
                            <small>{{ $pct }}% {!! $blocked ? '<span class="badge badge-danger">TEMPO DIBLOKIR</span>' : '' !!}</small>
                        </td>
                        <td>
                            @if($c->saldo_piutang > 0)
                            <button class="btn btn-sm btn-success btn-cicilan"
                                data-id="{{ $c->id }}"
                                data-nama="{{ $c->customer }}"
                                data-saldo="{{ $c->saldo_piutang }}"
                                data-toggle="modal" data-target="#modalCicilan">
                                <i class="fas fa-money-bill"></i> Bayar Cicilan
                            </button>
                            @else
                                <span class="badge badge-success">Lunas</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- HUTANG SUPPLIER -->
<div class="card">
    <div class="card-header"><h4>Buku Pembantu Hutang Supplier (Pembelian Tempo)</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kode PO</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Komoditas</th>
                        <th>Total PO</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Hutang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hutangSuppliers as $h)
                    <tr>
                        <td><strong>{{ $h->kode_pembelian }}</strong></td>
                        <td>{{ $h->tanggal_pembelian->format('d/m/Y') }}</td>
                        <td>{{ $h->supplier?->supplier }}</td>
                        <td>{{ $h->barang?->nama_barang }}</td>
                        <td>Rp {{ number_format($h->total_bayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($h->jumlah_dibayar, 0, ',', '.') }}</td>
                        <td class="text-danger font-weight-bold">Rp {{ number_format($h->sisa_hutang, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-bayar-sup"
                                data-id="{{ $h->id }}"
                                data-kode="{{ $h->kode_pembelian }}"
                                data-sisa="{{ $h->sisa_hutang }}"
                                data-toggle="modal" data-target="#modalBayarSup">
                                <i class="fas fa-check"></i> Pelunasan
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">Tidak ada hutang supplier yang belum lunas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Cicilan Piutang -->
<div class="modal fade" id="modalCicilan" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formCicilan" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Catat Pembayaran Cicilan Kasbon</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Pelanggan: <strong id="cic_nama"></strong><br>Saldo Piutang: <strong class="text-danger" id="cic_saldo"></strong></p>
                    <div class="form-group">
                        <label>Nominal Bayar (Rp) *</label>
                        <input type="number" min="1" step="500" name="nominal_bayar" id="cic_nominal" class="form-control" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Pelunasan tunai di kantor">
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Cicilan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bayar Hutang Supplier -->
<div class="modal fade" id="modalBayarSup" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formBayarSup" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pelunasan Hutang Supplier</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Kode PO: <strong id="sup_kode"></strong><br>Sisa Hutang: <strong class="text-danger" id="sup_sisa"></strong></p>
                    <div class="form-group">
                        <label>Nominal Bayar (Rp) *</label>
                        <input type="number" min="1" step="500" name="nominal_bayar" id="sup_nominal" class="form-control" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Pelunasan hutang supplier">
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_piutang').DataTable({ order: [] });

    $('.btn-cicilan').on('click', function() {
        let id = $(this).data('id');
        let saldo = parseFloat($(this).data('saldo'));
        $('#formCicilan').attr('action', '/piutang/' + id + '/bayar');
        $('#cic_nama').text($(this).data('nama'));
        $('#cic_saldo').text('Rp ' + Math.round(saldo).toLocaleString('id-ID'));
        $('#cic_nominal').attr('max', saldo).val(saldo);
    });

    $('.btn-bayar-sup').on('click', function() {
        let id = $(this).data('id');
        let sisa = parseFloat($(this).data('sisa'));
        $('#formBayarSup').attr('action', '/pembelian/' + id + '/bayar-hutang');
        $('#sup_kode').text($(this).data('kode'));
        $('#sup_sisa').text('Rp ' + Math.round(sisa).toLocaleString('id-ID'));
        $('#sup_nominal').attr('max', sisa).val(sisa);
    });
});
</script>
@endpush
