<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<\Database\Factories\SettingFactory> */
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
        'check_in_start',
        'late_after',
        'check_out_start',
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
