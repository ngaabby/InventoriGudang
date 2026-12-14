<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi — UD. Erick Tobing</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 7px 10px; }
        th { background: #f2f2f2; text-align: left; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .highlight { background: #eaf4ff; font-weight: bold; }
        .total { background: #e3f9e5; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>UD. ERICK TOBING — LAPORAN LABA RUGI</h2>
        <p style="margin:4px 0">Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
    </div>

    <table>
        <tr class="bold"><td>PENDAPATAN PENJUALAN</td><td class="right">Rp {{ number_format($pendapatanPenjualan, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Penjualan Tunai</td><td class="right">Rp {{ number_format($pendapatanTunai, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Penjualan Tempo (Kasbon)</td><td class="right">Rp {{ number_format($pendapatanTempo, 0, ',', '.') }}</td></tr>

        <tr class="bold"><td>HPP & BEBAN SUSUT KOMODITAS</td><td class="right">(Rp {{ number_format($hppPembelian + $totalNilaiSusut, 0, ',', '.') }})</td></tr>
        <tr><td style="padding-left:24px">HPP Pembelian (Barang Terjual)</td><td class="right">Rp {{ number_format($hppPembelian, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Nilai Susut Kering & Waste Gudang</td><td class="right">Rp {{ number_format($nilaiSusutGudang, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Nilai Susut Jalan Distribusi</td><td class="right">Rp {{ number_format($nilaiSusutJalan, 0, ',', '.') }}</td></tr>

        <tr class="highlight"><td>LABA KOTOR</td><td class="right">Rp {{ number_format($labaKotor, 0, ',', '.') }}</td></tr>

        <tr class="bold"><td>BIAYA OPERASIONAL (OpEx)</td><td class="right">(Rp {{ number_format($totalOpex, 0, ',', '.') }})</td></tr>
        <tr><td style="padding-left:24px">Biaya Operasional Lapangan</td><td class="right">Rp {{ number_format($opexLapangan, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Beban Gaji & Premi (Payroll)</td><td class="right">Rp {{ number_format($bebanGaji, 0, ',', '.') }}</td></tr>
        <tr><td style="padding-left:24px">Selisih Kas & Lainnya</td><td class="right">Rp {{ number_format($opexLain, 0, ',', '.') }}</td></tr>

        <tr class="total"><td>LABA BERSIH</td><td class="right">Rp {{ number_format($labaBersih, 0, ',', '.') }}</td></tr>
    </table>

    <h4 style="margin-top:24px">Analisis Margin per Komoditas</h4>
    <table>
        <thead>
            <tr>
                <th>Komoditas</th>
                <th class="right">Terjual (kg)</th>
                <th class="right">Pendapatan</th>
                <th class="right">HPP + Susut</th>
                <th class="right">Laba Kotor</th>
                <th class="right">Margin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($marginPerKomoditas as $m)
            <tr>
                <td>{{ $m['nama'] }}</td>
                <td class="right">{{ number_format($m['kg_terjual'], 2) }} kg</td>
                <td class="right">Rp {{ number_format($m['pendapatan'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($m['hpp'] + $m['susut'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($m['laba_kotor'], 0, ',', '.') }}</td>
                <td class="right">{{ $m['margin_pct'] }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 30px; text-align: right; font-size: 11px;">
        Dicetak oleh: {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }} WIB
    </p>
</body>
</html>
