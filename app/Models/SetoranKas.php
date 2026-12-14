<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SetoranKas extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'setoran_kas';

    protected $fillable = [
        'kode_setoran', 'pengeluaran_gudang_id', 'driver_id', 'tanggal_setoran',
        'total_penjualan_tunai', 'total_penjualan_tempo', 'total_cicilan_piutang',
        'biaya_bbm', 'biaya_retribusi', 'biaya_uang_makan', 'biaya_timbang_jalan',
        'biaya_opex_lain', 'total_biaya_opex', 'ekspektasi_setoran',
        'total_uang_fisik', 'selisih', 'status_verifikasi', 'catatan', 'verified_by'
    ];

    protected $casts = [
        'tanggal_setoran'       => 'datetime',
        'total_penjualan_tunai' => 'decimal:2',
        'total_penjualan_tempo' => 'decimal:2',
        'total_cicilan_piutang' => 'decimal:2',
        'biaya_bbm'             => 'decimal:2',
        'biaya_retribusi'       => 'decimal:2',
        'biaya_uang_makan'      => 'decimal:2',
        'biaya_timbang_jalan'   => 'decimal:2',
        'biaya_opex_lain'       => 'decimal:2',
        'total_biaya_opex'      => 'decimal:2',
        'ekspektasi_setoran'    => 'decimal:2',
        'total_uang_fisik'      => 'decimal:2',
        'selisih'               => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function dispatch()
    {
        return $this->belongsTo(PengeluaranGudang::class, 'pengeluaran_gudang_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function jurnalKeuangans()
    {
        return $this->hasMany(JurnalKeuangan::class, 'setoran_kas_id');
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "STR-{$dateStr}-";
        $last = self::where('kode_setoran', 'like', $prefix . '%')->orderByDesc('kode_setoran')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_setoran);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
