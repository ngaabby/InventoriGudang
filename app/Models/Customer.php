<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Customer extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_pelanggan', 'customer', 'kategori_pelanggan',
        'alamat_perkampungan', 'nomor_telepon',
        'limit_piutang', 'saldo_piutang', 'user_id'
    ];
    protected $guarded = ['id'];

    protected $casts = [
        'limit_piutang' => 'decimal:2',
        'saldo_piutang' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_pelanggan', 'customer', 'alamat_perkampungan', 'limit_piutang', 'saldo_piutang'])
            ->logOnlyDirty();
    }

    public function BarangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function penjualanHarians()
    {
        return $this->hasMany(PenjualanHarian::class, 'customer_id');
    }

    public function pembayaranPiutangs()
    {
        return $this->hasMany(PembayaranPiutang::class, 'customer_id');
    }

    public function isOverCreditLimit(float $additionalAmount = 0): bool
    {
        $limit = (float) $this->limit_piutang;
        $saldo = (float) $this->saldo_piutang;
        if ($limit <= 0) {
            return true;
        }
        if ($saldo >= $limit) {
            return true;
        }
        return ($saldo + $additionalAmount) > $limit;
    }

    public static function generateKode(): string
    {
        $last = self::whereNotNull('kode_pelanggan')->orderByDesc('id')->first();
        $num = 1;
        if ($last && preg_match('/PLG-(\d+)/', $last->kode_pelanggan, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = self::count() + 1;
        }
        return 'PLG-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
