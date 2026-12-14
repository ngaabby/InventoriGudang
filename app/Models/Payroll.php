<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Payroll extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_payroll', 'user_id', 'periode_bulan', 'tanggal_generate',
        'hari_hadir', 'jumlah_ritase', 'total_kg_terjual',
        'gaji_pokok', 'premi_ritase', 'insentif_kg',
        'potongan_kasbon', 'total_gaji_bersih', 'status', 'created_by'
    ];

    protected $casts = [
        'tanggal_generate'  => 'date',
        'total_kg_terjual'  => 'decimal:2',
        'gaji_pokok'        => 'decimal:2',
        'premi_ritase'      => 'decimal:2',
        'insentif_kg'       => 'decimal:2',
        'potongan_kasbon'   => 'decimal:2',
        'total_gaji_bersih' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateKode(string $periodeBulan): string
    {
        $ym = str_replace('-', '', $periodeBulan);
        $prefix = "PAY-{$ym}-";
        $last = self::where('kode_payroll', 'like', $prefix . '%')->orderByDesc('kode_payroll')->first();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last->kode_payroll);
            $seq = ((int) end($parts)) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
