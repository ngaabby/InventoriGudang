<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Pembelian extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_pembelian', 'tanggal_pembelian', 'supplier_id', 'barang_id', 'batch_stok_id',
        'berat_nota_kg', 'berat_timbang_gudang_kg', 'selisih_timbang_kg', 'grade',
        'harga_beli_per_kg', 'biaya_angkut_awal', 'total_bayar', 'hpp_awal_per_kg',
        'status_bayar', 'jumlah_dibayar', 'status_lunas', 'catatan', 'user_id'
    ];

    protected $casts = [
        'tanggal_pembelian'       => 'date',
        'berat_nota_kg'           => 'decimal:2',
        'berat_timbang_gudang_kg' => 'decimal:2',
        'selisih_timbang_kg'      => 'decimal:2',
        'harga_beli_per_kg'       => 'decimal:2',
        'biaya_angkut_awal'       => 'decimal:2',
        'total_bayar'             => 'decimal:2',
        'hpp_awal_per_kg'         => 'decimal:2',
        'jumlah_dibayar'          => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function batchStok()
    {
        return $this->belongsTo(BatchStok::class, 'batch_stok_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getSisaHutangAttribute(): float
    {
        return max(0, round((float) $this->total_bayar - (float) $this->jumlah_dibayar, 2));
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "PO-{$dateStr}-";
        $last = self::where('kode_pembelian', 'like', $prefix . '%')->orderByDesc('kode_pembelian')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_pembelian);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
