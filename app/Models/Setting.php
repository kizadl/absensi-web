<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'campus_name',
        'campus_lat',
        'campus_lng',
        'radius_meters',
        'timezone',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'campus_lat' => 'decimal:7',
            'campus_lng' => 'decimal:7',
            'radius_meters' => 'integer',
        ];
    }

    /**
     * Return the single global configuration row.
     */
    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
