@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Dashboard Driver / Sales Lapangan</h1>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1"><i class="fas fa-mobile-alt"></i> Aplikasi Mobile Sales Keliling (Offline-First PWA)</h4>
                    <p class="mb-0">Catat penjualan tunai/kasbon di perkampungan tanpa khawatir sinyal hilang + Cetak Struk Bluetooth Thermal 58mm.</p>
                </div>
                <a href="{{ route('mobile-sales.index') }}" class="btn btn-warning btn-lg text-dark font-weight-bold mt-2 mt-md-0">
                    <i class="fas fa-rocket"></i> BUKA MOBILE SALES SEKARANG
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h4>Alokasi Muatan Armada Saya</h4></div>
            <div class="card-body">
                @forelse($myDispatches as $d)
                <div class="border rounded p-3 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $d->kode_dispatch }} — {{ $d->barang?->nama_barang }}</strong>
                        <span class="badge badge-{{ $d->status === 'Berjalan' ? 'primary' : ($d->status === 'Direkonsiliasi' ? 'success' : 'warning') }}">{{ $d->status }}</span>
                    </div>
                    <small class="text-muted d-block">{{ $d->armada?->plat_nomor }} | Rute: {{ $d->rute_wilayah }}</small>
                    <div class="mt-2">
                        Muat: <strong>{{ number_format($d->berat_dimuat_kg, 2) }} kg</strong> |
                        Terjual: <strong class="text-success">{{ number_format($d->total_terjual_kg, 2) }} kg</strong> |
                        Sisa: <strong class="text-primary">{{ number_format($d->sisa_muatan_berjalan_kg, 2) }} kg</strong>
                    </div>
                </div>
                @empty
                <p class="text-muted mb-0">Belum ada penugasan muatan armada.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h4>Penjualan Hari Ini ({{ $mySalesToday->count() }} Transaksi)</h4></div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Kode</th><th>Warung</th><th>Kg</th><th>Total</th><th>Bayar</th></tr></thead>
                    <tbody>
                        @forelse($mySalesToday as $s)
                        <tr>
                            <td>{{ $s->kode_penjualan }}</td>
                            <td>{{ $s->customer?->customer }}</td>
                            <td>{{ number_format($s->berat_terjual_kg, 2) }}</td>
                            <td>Rp {{ number_format($s->subtotal, 0, ',', '.') }}</td>
                            <td><span class="badge badge-{{ $s->tipe_bayar === 'Tunai' ? 'success' : 'warning' }}">{{ $s->tipe_bayar }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
