@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Executive ERP Dashboard — UD. Erick Tobing</h1>
    <div class="ml-auto">
        <span class="badge badge-primary p-2 text-uppercase"><i class="fas fa-user-shield"></i> {{ auth()->user()?->role?->role }}</span>
    </div>
</div>

<!-- STATE EVENT ALERTS -->
@if($warningBatches->count() > 0)
<div class="alert alert-warning alert-has-icon">
    <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
    <div class="alert-body">
        <div class="alert-title">Peringatan Susut / Rotasi FIFO ({{ $warningBatches->count() }} Batch)</div>
        Ada {{ $warningBatches->count() }} batch persediaan dengan umur &gt; {{ $batasHari }} hari atau stok menipis.
        <a href="{{ route('batch-stok.index') }}" class="font-weight-bold text-dark ml-1"><u>Kelola Batch FIFO &rarr;</u></a>
    </div>
</div>
@endif

@if($blockedCustomers->count() > 0)
<div class="alert alert-danger alert-has-icon">
    <div class="alert-icon"><i class="fas fa-ban"></i></div>
    <div class="alert-body">
        <div class="alert-title">Peringatan Limit Kredit Pelanggan ({{ $blockedCustomers->count() }} Warung Diblokir Tempo)</div>
        @foreach($blockedCustomers as $bc)
            <span class="badge badge-light text-danger mr-1">{{ $bc->customer }} (Piutang Rp {{ number_format($bc->saldo_piutang,0,',','.') }} / Limit Rp {{ number_format($bc->limit_piutang,0,',','.') }})</span>
        @endforeach
    </div>
</div>
@endif

<!-- KPI CARDS ROW 1 -->
<div class="row">
    @if($canSeeFinance)
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-coins"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Omzet Bulan Ini</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($pl['pendapatanPenjualan'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-{{ $pl['labaBersih'] >= 0 ? 'success' : 'danger' }}"><i class="fas fa-chart-line"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Laba Bersih Real-Time</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($pl['labaBersih'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-weight-hanging"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Beban Susut (Gudang+Jalan)</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($pl['totalNilaiSusut'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Piutang Kasbon Beredar</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- KPI CARDS ROW 2 (OPERATIONAL) -->
<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-boxes"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Stok Gudang ({{ $activeBatchCount }} Batch)</h4></div>
                <div class="card-body">{{ number_format($totalStokKg, 2) }} kg</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-truck"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Armada Beroperasi</h4></div>
                <div class="card-body">{{ $armadaBeroperasi }} / {{ $totalArmada }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-cash-register"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Setoran Menunggu Rekon</h4></div>
                <div class="card-body">{{ $pendingSetoranCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-user-check"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Presensi Hadir Hari Ini</h4></div>
                <div class="card-body">{{ $presensiHariIni }} / {{ $totalPegawaiAktif }}</div>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS & MONITORING TABLES -->
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h4>Tren Pembelian vs Penjualan (7 Hari Terakhir)</h4>
            </div>
            <div class="card-body">
                <canvas id="erpTrendChart" height="125"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h4>Komoditas Stok Minimum</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Komoditas</th>
                                <th>Sisa Stok</th>
                                <th>Min.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangMinimum as $bm)
                            <tr>
                                <td><strong>{{ $bm->nama_barang }}</strong></td>
                                <td><span class="badge badge-danger">{{ number_format($bm->stok, 2) }} kg</span></td>
                                <td>{{ number_format($bm->stok_minimum, 2) }} kg</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Seluruh komoditas di atas batas stok minimum.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($canSeeFinance && count($pl['marginPerKomoditas']) > 0)
        <div class="card">
            <div class="card-header"><h4>Profitabilitas Margin Komoditas (Bulan Ini)</h4></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Komoditas</th><th>Laba Kotor</th><th>Margin</th></tr></thead>
                    <tbody>
                        @foreach($pl['marginPerKomoditas'] as $mc)
                        <tr>
                            <td>{{ $mc['nama'] }}</td>
                            <td class="font-weight-bold text-{{ $mc['laba_kotor'] >= 0 ? 'success' : 'danger' }}">Rp {{ number_format($mc['laba_kotor'], 0, ',', '.') }}</td>
                            <td><span class="badge badge-primary">{{ $mc['margin_pct'] }}%</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- RECENT DISPATCHES -->
<div class="card">
    <div class="card-header">
        <h4>Aktivitas Distribusi Armada Terbaru</h4>
        <div class="card-header-action">
            <a href="{{ route('dispatch.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Kode Dispatch</th>
                        <th>Armada & Driver</th>
                        <th>Rute Wilayah</th>
                        <th>Komoditas</th>
                        <th>Muat Pagi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentDispatches as $rd)
                    <tr>
                        <td><strong>{{ $rd->kode_dispatch }}</strong></td>
                        <td><span class="badge badge-dark">{{ $rd->armada?->plat_nomor }}</span> {{ $rd->driver?->name }}</td>
                        <td>{{ $rd->rute_wilayah }}</td>
                        <td>{{ $rd->barang?->nama_barang }}</td>
                        <td>{{ number_format($rd->berat_dimuat_kg, 2) }} kg</td>
                        <td><span class="badge badge-{{ $rd->status === 'Direkonsiliasi' ? 'success' : ($rd->status === 'Berjalan' ? 'primary' : 'warning') }}">{{ $rd->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('erpTrendChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: @json($chartPenjualan),
                backgroundColor: 'rgba(103, 119, 239, 0.85)'
            },
            {
                label: 'Pembelian (Rp)',
                data: @json($chartPembelian),
                backgroundColor: 'rgba(252, 84, 75, 0.75)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endpush
