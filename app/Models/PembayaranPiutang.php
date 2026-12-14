<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PembayaranPiutang extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_pembayaran', 'client_uuid', 'customer_id', 'pengeluaran_gudang_id',
        'driver_id', 'tanggal_bayar', 'nominal_bayar', 'keterangan', 'user_id'
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'nominal_bayar' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function dispatch()
    {
        return $this->belongsTo(PengeluaranGudang::class, 'pengeluaran_gudang_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "CIC-{$dateStr}-";
        $last = self::where('kode_pembayaran', 'like', $prefix . '%')->orderByDesc('kode_pembayaran')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_pembayaran);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
