<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'note',
        'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Check if given date is a holiday
     * 
     * @param Carbon|string $date
     * @return bool
     */
    public static function isHoliday($date)
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        return self::where('date', $date->format('Y-m-d'))
                   ->where('is_active', true)
                   ->exists();
    }

    /**
     * Get holiday for given date
     * 
     * @param Carbon|string $date
     * @return Holiday|null
     */
    public static function getHoliday($date)
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        return self::where('date', $date->format('Y-m-d'))
                   ->where('is_active', true)
                   ->first();
    }
}
