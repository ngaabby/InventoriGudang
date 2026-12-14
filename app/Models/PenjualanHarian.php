<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PenjualanHarian extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_penjualan', 'client_uuid', 'pengeluaran_gudang_id',
        'customer_id', 'driver_id', 'tanggal_transaksi',
        'berat_terjual_kg', 'harga_jual_per_kg', 'subtotal',
        'tipe_bayar', 'synced_from_offline', 'catatan'
    ];

    protected $casts = [
        'tanggal_transaksi'   => 'datetime',
        'berat_terjual_kg'    => 'decimal:2',
        'harga_jual_per_kg'   => 'decimal:2',
        'subtotal'            => 'decimal:2',
        'synced_from_offline' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function dispatch()
    {
        return $this->belongsTo(PengeluaranGudang::class, 'pengeluaran_gudang_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "TRX-{$dateStr}-";
        $last = self::where('kode_penjualan', 'like', $prefix . '%')->orderByDesc('kode_penjualan')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_penjualan);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
