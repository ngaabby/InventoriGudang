<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nota Pembelian {{ $pembelian->kode_pembelian }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .text-right { text-align: right; }
        .meta td { border: none; padding: 4px 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>UD. ERICK TOBING — NOTA PEMBELIAN & QC GUDANG</h2>
        <p style="margin:4px 0">Distribusi Bawang & Rempah Dapur | Jl. Pasar Induk Lau Cih No. 18, Medan</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Kode PO:</strong> {{ $pembelian->kode_pembelian }}</td>
            <td><strong>Kode Batch FIFO:</strong> {{ $pembelian->batchStok?->kode_batch }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal:</strong> {{ $pembelian->tanggal_pembelian->format('d/m/Y') }}</td>
            <td><strong>Supplier:</strong> {{ $pembelian->supplier?->supplier }} ({{ str_replace('_', ' ', $pembelian->supplier?->kategori ?? '') }})</td>
        </tr>
        <tr>
            <td><strong>Status Bayar:</strong> {{ $pembelian->status_bayar }} ({{ $pembelian->status_lunas }})</td>
            <td><strong>Petugas QC:</strong> {{ $pembelian->user?->name ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Komoditas</th>
                <th>Grade QC</th>
                <th class="text-right">Berat Nota</th>
                <th class="text-right">Timbang Gudang</th>
                <th class="text-right">Selisih</th>
                <th class="text-right">Harga/Kg</th>
                <th class="text-right">Biaya Angkut</th>
                <th class="text-right">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pembelian->barang?->nama_barang }}</td>
                <td>{{ $pembelian->grade }}</td>
                <td class="text-right">{{ number_format($pembelian->berat_nota_kg, 2) }} kg</td>
                <td class="text-right">{{ number_format($pembelian->berat_timbang_gudang_kg, 2) }} kg</td>
                <td class="text-right">{{ number_format($pembelian->selisih_timbang_kg, 2) }} kg</td>
                <td class="text-right">Rp {{ number_format($pembelian->harga_beli_per_kg, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pembelian->biaya_angkut_awal, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 14px;">
        <strong>HPP Awal per Kg:</strong> Rp {{ number_format($pembelian->hpp_awal_per_kg, 0, ',', '.') }} / kg<br>
        <strong>Catatan:</strong> {{ $pembelian->catatan ?: '-' }}
    </p>

    <p style="margin-top: 40px; text-align: right; font-size: 11px;">
        Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
    </p>
</body>
</html>
