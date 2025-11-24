<?php

namespace App\Helpers;

class TimeHelper
{
    /**
     * Get Indonesian timezone abbreviation based on timezone
     * 
     * @param string|null $timezone
     * @return string
     */
    public static function getIndonesianTimezone($timezone = null)
    {
        $timezone = $timezone ?? config('app.timezone', 'UTC');
        
        // Map timezone to Indonesian timezone abbreviations
        $timezoneMap = [
            'Asia/Jakarta' => 'WIB',
            'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Ujung_Pandang' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            'Asia/Dili' => 'WIT',
        ];
        
        // Check if timezone is in the map
        if (isset($timezoneMap[$timezone])) {
            return $timezoneMap[$timezone];
        }
        
        // Try to detect from offset
        try {
            $dt = new \DateTime('now', new \DateTimeZone($timezone));
            $offset = $dt->getOffset();
            $hours = $offset / 3600;
            
            if ($hours == 7) {
                return 'WIB';
            } elseif ($hours == 8) {
                return 'WITA';
            } elseif ($hours == 9) {
                return 'WIT';
            }
        } catch (\Exception $e) {
            // If timezone is invalid, default to WIB
        }
        
        // Default to WIB (Western Indonesian Time)
        return 'WIB';
    }
    
    /**
     * Format time with Indonesian timezone
     * 
     * @param string $time
     * @param string|null $timezone
     * @return string
     */
    public static function formatTimeWithTimezone($time, $timezone = null)
    {
        $tz = self::getIndonesianTimezone($timezone);
        return $time . ' ' . $tz;
    }
}

