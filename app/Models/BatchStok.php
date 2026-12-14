<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BatchStok extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_batch', 'barang_id', 'supplier_id', 'tgl_masuk', 'grade',
        'berat_awal_kg', 'sisa_berat_kg', 'total_susut_kering_kg',
        'total_busuk_kg', 'harga_beli_per_kg', 'status', 'user_id'
    ];

    protected $casts = [
        'tgl_masuk'             => 'date',
        'berat_awal_kg'         => 'decimal:2',
        'sisa_berat_kg'         => 'decimal:2',
        'total_susut_kering_kg' => 'decimal:2',
        'total_busuk_kg'        => 'decimal:2',
        'harga_beli_per_kg'     => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_batch', 'grade', 'sisa_berat_kg', 'total_susut_kering_kg', 'total_busuk_kg', 'status'])
            ->logOnlyDirty();
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function pembelian()
    {
        return $this->hasOne(Pembelian::class, 'batch_stok_id');
    }

    public function susutStoks()
    {
        return $this->hasMany(SusutStok::class, 'batch_stok_id');
    }

    public function pengeluaranGudangs()
    {
        return $this->hasMany(PengeluaranGudang::class, 'batch_stok_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getUmurHariAttribute(): int
    {
        return $this->tgl_masuk ? Carbon::parse($this->tgl_masuk)->diffInDays(Carbon::today()) : 0;
    }

    public function getIsWarningSusutAttribute(): bool
    {
        $batasHari = (int) Setting::getValue('batas_umur_batch_hari', 5);
        return (float) $this->sisa_berat_kg > 0 && (
            $this->umur_hari > $batasHari ||
            ($this->barang && (float) $this->sisa_berat_kg <= (float) $this->barang->stok_minimum)
        );
    }

    public function refreshStatus(): void
    {
        $sisa = (float) $this->sisa_berat_kg;
        $min = $this->barang ? (float) $this->barang->stok_minimum : 10.0;
        if ($sisa <= 0) {
            $this->sisa_berat_kg = 0;
            $this->status = 'Habis';
        } elseif ($sisa <= $min) {
            $this->status = 'Menipis';
        } else {
            $this->status = 'Aktif';
        }
        $this->save();
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "BATCH-{$dateStr}-";
        $last = self::where('kode_batch', 'like', $prefix . '%')->orderByDesc('kode_batch')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_batch);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
