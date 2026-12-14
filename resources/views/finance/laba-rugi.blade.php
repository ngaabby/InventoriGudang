@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Laporan Laba Rugi Real-Time & Analisis Margin Komoditas</h1>
    <div class="ml-auto">
        <a href="{{ route('laporan-laba-rugi.print', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF Laba Rugi
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="form-inline">
            <label class="mr-2 font-weight-bold">Periode Laporan:</label>
            <input type="date" name="dari" class="form-control mr-2" value="{{ $dari }}">
            <span class="mr-2">s/d</span>
            <input type="date" name="sampai" class="form-control mr-2" value="{{ $sampai }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Tampilkan</button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-coins"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Pendapatan Penjualan</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($pendapatanPenjualan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger"><i class="fas fa-chart-area"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Beban Susut (Gudang+Jalan)</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($totalNilaiSusut, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-chart-line"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Laba Kotor</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-{{ $labaBersih >= 0 ? 'success' : 'danger' }}"><i class="fas fa-trophy"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Laba Bersih</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h4>Struktur Laba Rugi (Sesuai Formula ERP UD. Erick Tobing)</h4></div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr class="bg-light font-weight-bold">
                        <td>PENDAPATAN PENJUALAN</td>
                        <td class="text-right text-primary">Rp {{ number_format($pendapatanPenjualan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Penjualan Tunai</td>
                        <td class="text-right">Rp {{ number_format($pendapatanTunai, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Penjualan Tempo (Kasbon)</td>
                        <td class="text-right">Rp {{ number_format($pendapatanTempo, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-light font-weight-bold">
                        <td>HARGA POKOK PENJUALAN & BEBAN SUSUT</td>
                        <td class="text-right text-danger">(Rp {{ number_format($hppPembelian + $totalNilaiSusut, 0, ',', '.') }})</td>
                    </tr>
                    <tr>
                        <td class="pl-4">HPP Pembelian (Barang Terjual)</td>
                        <td class="text-right">Rp {{ number_format($hppPembelian, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Nilai Susut Kering & Barang Busuk Gudang</td>
                        <td class="text-right text-danger">Rp {{ number_format($nilaiSusutGudang, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Nilai Susut Jalan Distribusi Armada</td>
                        <td class="text-right text-danger">Rp {{ number_format($nilaiSusutJalan, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-info font-weight-bold">
                        <td>LABA KOTOR</td>
                        <td class="text-right">Rp {{ number_format($labaKotor, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-light font-weight-bold">
                        <td>BIAYA OPERASIONAL (OpEx)</td>
                        <td class="text-right text-danger">(Rp {{ number_format($totalOpex, 0, ',', '.') }})</td>
                    </tr>
                    <tr>
                        <td class="pl-4">OpEx Lapangan (BBM, Retribusi, Makan, Timbang)</td>
                        <td class="text-right">Rp {{ number_format($opexLapangan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Beban Gaji & Premi Karyawan (Payroll)</td>
                        <td class="text-right">Rp {{ number_format($bebanGaji, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Selisih Kas & Biaya Lainnya</td>
                        <td class="text-right">Rp {{ number_format($opexLain, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-{{ $labaBersih >= 0 ? 'success' : 'danger' }} font-weight-bold" style="font-size:16px">
                        <td>LABA BERSIH PERIODE INI</td>
                        <td class="text-right">Rp {{ number_format($labaBersih, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h4>Analisis Margin Profitabilitas per Komoditas</h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Komoditas</th>
                                <th>Terjual (kg)</th>
                                <th>Pendapatan</th>
                                <th>HPP + Susut</th>
                                <th>Laba Kotor</th>
                                <th>Margin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($marginPerKomoditas as $m)
                            <tr>
                                <td><strong>{{ $m['nama'] }}</strong></td>
                                <td>{{ number_format($m['kg_terjual'], 2) }}</td>
                                <td>Rp {{ number_format($m['pendapatan'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($m['hpp'] + $m['susut'], 0, ',', '.') }}</td>
                                <td class="font-weight-bold text-{{ $m['laba_kotor'] >= 0 ? 'success' : 'danger' }}">
                                    Rp {{ number_format($m['laba_kotor'], 0, ',', '.') }}
                                </td>
                                <td><span class="badge badge-{{ $m['margin_pct'] >= 15 ? 'success' : 'warning' }}">{{ $m['margin_pct'] }}%</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi penjualan pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
