<?php

namespace App\Helpers;

use App\Models\ShopSetting;
use App\Models\Holiday;
use Carbon\Carbon;

class ShopHelper
{
    /**
     * Check if shop is currently open
     * 
     * Logic:
     * - Open Mon-Fri: 07:00 - 18:00
     * - Open Sat-Sun: 07:00 - 16:00
     * - Closed if date is in holidays table
     * - Closed if emergency_close is enabled
     * 
     * @param Carbon|null $datetime
     * @return bool
     */
    public static function isOpen($datetime = null)
    {
        $datetime = $datetime ?? Carbon::now();

        // Check emergency closure
        if (ShopSetting::get('emergency_close', false)) {
            return false;
        }

        // Check if today is a holiday
        if (Holiday::isHoliday($datetime)) {
            return false;
        }

        // Get day of week (1 = Monday, 7 = Sunday)
        $dayOfWeek = $datetime->dayOfWeek;
        $hour = $datetime->hour;
        $minute = $datetime->minute;
        $currentTime = ($hour * 60) + $minute; // Convert to minutes

        // Monday to Friday (1-5)
        if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
            $openTime = 7 * 60;  // 07:00 = 420 minutes
            $closeTime = 18 * 60; // 18:00 = 1080 minutes
            
            return $currentTime >= $openTime && $currentTime < $closeTime;
        }

        // Saturday and Sunday (6-0)
        if ($dayOfWeek == 6 || $dayOfWeek == 0) {
            $openTime = 7 * 60;  // 07:00 = 420 minutes
            $closeTime = 16 * 60; // 16:00 = 960 minutes
            
            return $currentTime >= $openTime && $currentTime < $closeTime;
        }

        return false;
    }

    /**
     * Get reason why shop is closed
     * 
     * @param Carbon|null $datetime
     * @return string|null
     */
    public static function getClosedReason($datetime = null)
    {
        $datetime = $datetime ?? Carbon::now();

        // Check emergency closure
        if (ShopSetting::get('emergency_close', false)) {
            return ShopSetting::get('emergency_close_message', 'Toko sedang tutup sementara.');
        }

        // Check holiday
        $holiday = Holiday::getHoliday($datetime);
        if ($holiday) {
            return "Toko libur: {$holiday->name}. " . ($holiday->note ?? '');
        }

        // Check time-based closure
        $dayOfWeek = $datetime->dayOfWeek;
        $hour = $datetime->hour;

        if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
            // Weekday
            if ($hour < 7) {
                return "Toko buka pada pukul 07:00 WIB.";
            }
            if ($hour >= 18) {
                return "Toko sudah tutup. Buka kembali besok pukul 07:00 WIB.";
            }
        } else {
            // Weekend
            if ($hour < 7) {
                return "Toko buka pada pukul 07:00 WIB.";
            }
            if ($hour >= 16) {
                return "Toko sudah tutup. Buka kembali besok pukul 07:00 WIB.";
            }
        }

        return "Toko sedang tutup.";
    }

    /**
     * Get shop operating hours text
     * 
     * @return string
     */
    public static function getOperatingHours()
    {
        return "Senin - Jumat: 07:00 - 18:00 WIB | Sabtu - Minggu: 07:00 - 16:00 WIB";
    }

    /**
     * Check if we should show closed banner/modal
     * 
     * @return bool
     */
    public static function shouldShowClosedBanner()
    {
        return !self::isOpen();
    }
}
