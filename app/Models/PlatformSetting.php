<?php

/**
 * Tujuan file: Model Eloquent untuk tabel platform_settings sebagai penyimpanan
 * konfigurasi global platform TokoKita.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
        'description',
    ];

    /**
     * Mengambil nilai pengaturan berdasarkan key dengan nilai default opsional.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }
}
