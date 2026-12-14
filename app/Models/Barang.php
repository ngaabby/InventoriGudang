<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Barang extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_barang', 'nama_barang', 'deskripsi', 'gambar',
        'stok_minimum', 'stok', 'toleransi_susut_persen',
        'harga_jual_default', 'jenis_id', 'satuan_id', 'user_id'
    ];
    protected $guarded = ['id'];
    protected $ignoreChangedAttributes = ['updated_at'];

    protected $casts = [
        'stok'                   => 'decimal:2',
        'stok_minimum'           => 'decimal:2',
        'toleransi_susut_persen' => 'decimal:2',
        'harga_jual_default'     => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_barang', 'nama_barang', 'stok', 'stok_minimum', 'toleransi_susut_persen', 'harga_jual_default'])
            ->logOnlyDirty();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function batchStoks()
    {
        return $this->hasMany(BatchStok::class, 'barang_id');
    }

    public function activeBatchesFifo()
    {
        return $this->hasMany(BatchStok::class, 'barang_id')
            ->where('sisa_berat_kg', '>', 0)
            ->orderBy('tgl_masuk', 'asc')
            ->orderBy('id', 'asc');
    }

    public function syncStokFromBatches(): void
    {
        $total = $this->batchStoks()->sum('sisa_berat_kg');
        $this->stok = round((float) $total, 2);
        $this->save();
    }
}
