@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Penjualan Lapangan (Order-to-Cash)</h1>
    <div class="ml-auto">
        <a href="{{ route('mobile-sales.index') }}" class="btn btn-success">
            <i class="fas fa-mobile-alt"></i> Buka Aplikasi Mobile Sales (Offline-First)
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-receipt"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Transaksi</h4></div>
                <div class="card-body">{{ $summary['total_trx'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-weight-hanging"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Kg Terjual</h4></div>
                <div class="card-body">{{ number_format($summary['total_kg'], 2) }} kg</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-money-bill"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Penjualan Tunai</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_tunai'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-handshake"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Penjualan Kasbon (Tempo)</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_tempo'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h4>Riwayat Transaksi Penjualan Keliling</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_penjualan">
                <thead>
                    <tr>
                        <th>Kode TRX / Waktu</th>
                        <th>Dispatch / Armada</th>
                        <th>Driver / Sales</th>
                        <th>Pelanggan (Warung)</th>
                        <th>Komoditas</th>
                        <th>Berat (kg)</th>
                        <th>Harga / Kg</th>
                        <th>Subtotal</th>
                        <th>Pembayaran</th>
                        <th>Sinkronisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualans as $p)
                    <tr>
                        <td>
                            <strong>{{ $p->kode_penjualan }}</strong><br>
                            <small class="text-muted">{{ $p->tanggal_transaksi->format('d/m/Y H:i') }}</small>
                        </td>
                        <td>
                            {{ $p->dispatch?->kode_dispatch }}<br>
                            <small class="badge badge-dark">{{ $p->dispatch?->armada?->plat_nomor }}</small>
                        </td>
                        <td>{{ $p->driver?->name }}</td>
                        <td>
                            <strong>{{ $p->customer?->customer }}</strong><br>
                            <small class="text-muted">{{ $p->customer?->alamat_perkampungan }}</small>
                        </td>
                        <td>{{ $p->dispatch?->barang?->nama_barang }}</td>
                        <td>{{ number_format($p->berat_terjual_kg, 2) }} kg</td>
                        <td>Rp {{ number_format($p->harga_jual_per_kg, 0, ',', '.') }}</td>
                        <td><strong>Rp {{ number_format($p->subtotal, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $p->tipe_bayar === 'Tunai' ? 'success' : 'warning' }}">
                                {{ $p->tipe_bayar }}
                            </span>
                        </td>
                        <td>
                            @if($p->synced_from_offline)
                                <span class="badge badge-info"><i class="fas fa-wifi"></i> Offline Sync</span>
                            @else
                                <span class="badge badge-light border">Online</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_penjualan').DataTable({ order: [] });
});
</script>
@endpush
