<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan {{ $dispatch->kode_dispatch }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #bbb; padding: 8px; }
        th { background: #f3f3f3; }
        .meta td { border: none; padding: 4px 6px; }
        .sign-table td { border: none; text-align: center; padding-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>UD. ERICK TOBING — SURAT JALAN MUATAN ARMADA</h2>
        <p style="margin:4px 0">Handover / Dispatch Distribusi Keliling Bawang & Rempah</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Kode Dispatch:</strong> {{ $dispatch->kode_dispatch }}</td>
            <td><strong>Tanggal / Jam Muat:</strong> {{ $dispatch->tgl_muat->format('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td><strong>Armada:</strong> {{ $dispatch->armada?->plat_nomor }} ({{ str_replace('_', ' ', $dispatch->armada?->jenis_kendaraan ?? '') }})</td>
            <td><strong>Driver / Sales:</strong> {{ $dispatch->driver?->name }}</td>
        </tr>
        <tr>
            <td><strong>Rute Wilayah:</strong> {{ $dispatch->rute_wilayah }}</td>
            <td><strong>Status Verifikasi:</strong> {{ $dispatch->verifikasi_driver ? 'Terverifikasi Dua Arah' : 'Menunggu Verifikasi Driver' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Kode Batch (FIFO)</th>
                <th>Komoditas</th>
                <th>Grade</th>
                <th>Berat Dimuat (kg)</th>
                <th>Harga Jual Rencana / Kg</th>
                <th>Sisa Kembali (kg)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $dispatch->batchStok?->kode_batch }}</td>
                <td>{{ $dispatch->barang?->nama_barang }}</td>
                <td>{{ $dispatch->batchStok?->grade }}</td>
                <td style="text-align:right"><strong>{{ number_format($dispatch->berat_dimuat_kg, 2) }} kg</strong></td>
                <td style="text-align:right">Rp {{ number_format($dispatch->harga_jual_rencana, 0, ',', '.') }}</td>
                <td style="text-align:right">{{ $dispatch->sisa_kembali_kg !== null ? number_format($dispatch->sisa_kembali_kg, 2) . ' kg' : '________ kg' }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:12px;"><strong>Catatan:</strong> {{ $dispatch->catatan ?: '-' }}</p>

    <table class="sign-table">
        <tr>
            <td>Diserahkan oleh,<br>Staf Gudang<br><br><br><strong>({{ $dispatch->user?->name ?? '_______________' }})</strong></td>
            <td>Diterima & Diverifikasi oleh,<br>Driver / Sales Lapangan<br><br><br><strong>({{ $dispatch->driver?->name ?? '_______________' }})</strong></td>
            <td>Diketahui oleh,<br>Kasir / Finance<br><br><br><strong>(_____________________)</strong></td>
        </tr>
    </table>
</body>
</html>
