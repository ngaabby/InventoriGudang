<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PengeluaranGudang extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_dispatch', 'tgl_muat', 'armada_id', 'driver_id',
        'batch_stok_id', 'barang_id', 'rute_wilayah',
        'berat_dimuat_kg', 'harga_jual_rencana', 'sisa_kembali_kg',
        'susut_jalan_kg', 'bbm_liter', 'verifikasi_driver',
        'waktu_verifikasi_driver', 'waktu_checkin', 'status', 'catatan', 'user_id'
    ];

    protected $casts = [
        'tgl_muat'                => 'datetime',
        'waktu_verifikasi_driver' => 'datetime',
        'waktu_checkin'           => 'datetime',
        'berat_dimuat_kg'         => 'decimal:2',
        'harga_jual_rencana'      => 'decimal:2',
        'sisa_kembali_kg'         => 'decimal:2',
        'susut_jalan_kg'          => 'decimal:2',
        'bbm_liter'               => 'decimal:2',
        'verifikasi_driver'       => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function batchStok()
    {
        return $this->belongsTo(BatchStok::class, 'batch_stok_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penjualanHarians()
    {
        return $this->hasMany(PenjualanHarian::class, 'pengeluaran_gudang_id');
    }

    public function pembayaranPiutangs()
    {
        return $this->hasMany(PembayaranPiutang::class, 'pengeluaran_gudang_id');
    }

    public function setoranKas()
    {
        return $this->hasOne(SetoranKas::class, 'pengeluaran_gudang_id');
    }

    public function getTotalTerjualKgAttribute(): float
    {
        return round((float) $this->penjualanHarians()->sum('berat_terjual_kg'), 2);
    }

    public function getSisaMuatanBerjalanKgAttribute(): float
    {
        return max(0, round((float) $this->berat_dimuat_kg - $this->total_terjual_kg, 2));
    }

    public function getToleransiSusutMaksKgAttribute(): float
    {
        $persen = $this->barang?->toleransi_susut_persen ?? (float) Setting::getValue('toleransi_susut_jalan_persen', 2.0);
        return round((float) $this->berat_dimuat_kg * ((float) $persen / 100), 2);
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "DSP-{$dateStr}-";
        $last = self::where('kode_dispatch', 'like', $prefix . '%')->orderByDesc('kode_dispatch')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_dispatch);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
