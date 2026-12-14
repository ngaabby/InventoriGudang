<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'label'];

    public static function getValue(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function setValue(string $key, $value, ?string $label = null): void
    {
        self::updateOrCreate(
            ['key' => $key],
            array_filter(['value' => (string) $value, 'label' => $label], fn($v) => $v !== null)
        );
    }
}
