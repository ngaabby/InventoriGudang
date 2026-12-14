<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji {{ $payroll->kode_payroll }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; }
        th { background: #f2f2f2; text-align: left; }
        .right { text-align: right; }
        .meta td { border: none; padding: 4px 6px; }
        .total { background: #e8f5e9; font-weight: bold; font-size: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>UD. ERICK TOBING — SLIP GAJI KARYAWAN</h2>
        <p style="margin:4px 0">Periode Penggajian: {{ $payroll->periode_bulan }} | Kode: {{ $payroll->kode_payroll }}</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Nama Pegawai:</strong> {{ $payroll->user?->name }}</td>
            <td><strong>Kode Pegawai:</strong> {{ $payroll->user?->kode_pegawai ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jabatan / Peran:</strong> {{ strtoupper($payroll->user?->role?->role ?? '-') }}</td>
            <td><strong>Status Pembayaran:</strong> {{ $payroll->status }}</td>
        </tr>
        <tr>
            <td><strong>Kehadiran:</strong> {{ $payroll->hari_hadir }} Hari</td>
            <td><strong>Performa Distribusi:</strong> {{ $payroll->jumlah_ritase }} Ritase | {{ number_format($payroll->total_kg_terjual, 2) }} kg terjual</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Komponen Penggajian</th>
                <th class="right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Gaji Pokok Bulanan</td><td class="right">Rp {{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td></tr>
            <tr><td>Premi Ritase Pengiriman ({{ $payroll->jumlah_ritase }} rit)</td><td class="right">Rp {{ number_format($payroll->premi_ritase, 0, ',', '.') }}</td></tr>
            <tr><td>Insentif Penjualan Komoditas ({{ number_format($payroll->total_kg_terjual, 2) }} kg)</td><td class="right">Rp {{ number_format($payroll->insentif_kg, 0, ',', '.') }}</td></tr>
            <tr><td>Potongan Kasbon Karyawan</td><td class="right" style="color:#c00">- Rp {{ number_format($payroll->potongan_kasbon, 0, ',', '.') }}</td></tr>
            <tr class="total"><td>TOTAL GAJI BERSIH DITERIMA</td><td class="right">Rp {{ number_format($payroll->total_gaji_bersih, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <p style="margin-top: 40px; text-align: right; font-size: 11px;">
        Dicetak oleh HR / Owner pada {{ now()->format('d/m/Y H:i') }} WIB
    </p>
</body>
</html>
