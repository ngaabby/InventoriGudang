<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, LogsActivity;

    protected $fillable = [
        'kode_pegawai',
        'name',
        'email',
        'no_hp',
        'dokumen_identitas',
        'password',
        'role_id',
        'gaji_pokok',
        'premi_per_ritase',
        'insentif_per_kg',
        'kasbon_karyawan',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'gaji_pokok'        => 'decimal:2',
        'premi_per_ritase'  => 'decimal:2',
        'insentif_per_kg'   => 'decimal:2',
        'kasbon_karyawan'   => 'decimal:2',
        'status_aktif'      => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_pegawai', 'name', 'email', 'no_hp', 'role_id', 'gaji_pokok', 'kasbon_karyawan', 'status_aktif'])
            ->logOnlyDirty();
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function pengeluaranGudangs()
    {
        return $this->hasMany(PengeluaranGudang::class, 'driver_id');
    }

    public function penjualanHarians()
    {
        return $this->hasMany(PenjualanHarian::class, 'driver_id');
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'user_id');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class, 'user_id');
    }

    public function hasRole(string|array $roles): bool
    {
        $userRole = $this->role?->role;
        if (is_array($roles)) {
            return in_array($userRole, $roles);
        }
        return $userRole === $roles;
    }

    public static function generateKode(): string
    {
        $last = self::whereNotNull('kode_pegawai')->orderByDesc('id')->first();
        $num = 1;
        if ($last && preg_match('/PGW-(\d+)/', $last->kode_pegawai, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = self::count() + 1;
        }
        return 'PGW-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
