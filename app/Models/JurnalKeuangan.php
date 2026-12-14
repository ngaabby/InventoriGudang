<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class JurnalKeuangan extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_jurnal', 'tanggal', 'kategori', 'jenis_akun',
        'referensi_kode', 'setoran_kas_id', 'keterangan', 'nominal', 'user_id'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'nominal' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function setoranKas()
    {
        return $this->belongsTo(SetoranKas::class, 'setoran_kas_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateKode(?string $tanggal = null): string
    {
        $dateStr = $tanggal ? Carbon::parse($tanggal)->format('Ymd') : now()->format('Ymd');
        $prefix = "JRN-{$dateStr}-";
        $last = self::where('kode_jurnal', 'like', $prefix . '%')->orderByDesc('kode_jurnal')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_jurnal);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }

    public static function record(
        string $kategori,
        string $jenisAkun,
        float $nominal,
        string $keterangan,
        ?string $referensiKode = null,
        ?int $setoranKasId = null,
        ?int $userId = null,
        $tanggal = null
    ): self {
        return self::create([
            'kode_jurnal'    => self::generateKode($tanggal ? Carbon::parse($tanggal)->toDateString() : null),
            'tanggal'        => $tanggal ?? now(),
            'kategori'       => $kategori,
            'jenis_akun'     => $jenisAkun,
            'referensi_kode' => $referensiKode,
            'setoran_kas_id' => $setoranKasId,
            'keterangan'     => $keterangan,
            'nominal'        => round(abs($nominal), 2),
            'user_id'        => $userId ?? auth()->id(),
        ]);
    }
}
