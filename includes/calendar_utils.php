<?php
/**
 * Ethiopian Calendar Utility Class
 */
class EthiopicCalendar {
    private static $months = [
        1 => "Meskerem (መስከረም)",
        2 => "Tikimt (ጥቅምት)",
        3 => "Hidar (ህዳር)",
        4 => "Tahsas (ታኅሣሥ)",
        5 => "Tir (ጥር)",
        6 => "Yakatit (የካቲት)",
        7 => "Magabit (መጋቢት)",
        8 => "Miyazya (ሚያዝያ)",
        9 => "Ginbot (ግንቦት)",
        10 => "Sene (ሰኔ)",
        11 => "Hamle (ሐምሌ)",
        12 => "Nehasse (ነሐሴ)",
        13 => "Pagume (ጳጉሜ)"
    ];

    public static function getMonths() {
        return self::$months;
    }

    /**
     * Convert Gregorian Date to Ethiopian Date
     * Simple fixed offset approximation (not 100% accurate for historical dates, but okay for current bookings)
     * For 100% accuracy, use JDN conversion.
     */
    public static function gregToEth($gregorianDate) {
        // A more robust conversion
        $dateTime = new DateTime($gregorianDate);
        $year = (int)$dateTime->format('Y');
        $month = (int)$dateTime->format('n');
        $day = (int)$dateTime->format('j');

        $jdn = self::gregToJdn($year, $month, $day);
        return self::jdnToEth($jdn);
    }

    public static function ethToGreg($eyear, $emonth, $eday) {
        $jdn = self::ethToJdn($eyear, $emonth, $eday);
        return self::jdnToGreg($jdn);
    }

    private static function gregToJdn($year, $month, $day) {
        return (int)((1461 * ($year + 4800 + (int)(($month - 14) / 12))) / 4) +
               (int)((367 * ($month - 2 - 12 * ((int)(($month - 14) / 12)))) / 12) -
               (int)((3 * ((int)(($year + 4900 + (int)(($month - 14) / 12)) / 100))) / 4) +
               $day - 32075;
    }

    private static function ethToJdn($eyear, $emonth, $eday) {
        $era = 1724221;
        return (int)($era + ($eyear - 1) * 365 + (int)($eyear / 4) + ($emonth - 1) * 30 + $eday - 1);
    }

    private static function jdnToEth($jdn) {
        $era = 1724221;
        $diff = $jdn - $era;
        
        $eyear = (int)((4 * $diff + 3) / 1461);
        $rem = $diff - (int)(365 * $eyear + (int)($eyear / 4));
        
        $emonth = (int)($rem / 30) + 1;
        $eday = ($rem % 30) + 1;
        
        if ($emonth > 13) {
            $emonth = 13;
            $eday = $rem - 360;
        }
        
        // Final adjust for year 1-based
        $eyear += 1;
        
        if ($emonth == 0) { // Should not happen with current logic, but for safety
           $emonth = 13;
           $eyear -= 1;
        }

        return [
            'year' => $eyear,
            'month' => $emonth,
            'day' => $eday,
            'month_name' => self::$months[$emonth]
        ];
    }

    private static function jdnToGreg($jdn) {
        $l = $jdn + 68569;
        $n = (int)((4 * $l) / 146097);
        $l = $l - (int)((146097 * $n + 3) / 4);
        $i = (int)((4000 * ($l + 1)) / 1461001);
        $l = $l - (int)((1461 * $i) / 4) + 31;
        $j = (int)((80 * $l) / 2447);
        $day = $l - (int)((2447 * $j) / 80);
        $l = (int)($j / 11);
        $month = $j + 2 - 12 * $l;
        $year = 100 * ($n - 49) + $i + $l;

        return "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
    }
    
    /**
     * Convert GC time to EC time label
     * Example: 9:00 AM GC -> 3:00 (Day) EC
     */
    public static function convertTimeToEth($gcTime) {
        $ts = strtotime($gcTime);
        $hour = (int)date('H', $ts);
        
        $ethHour = ($hour - 6);
        if ($ethHour < 0) $ethHour += 24;
        
        // Refined labels:
        // 6 AM - 12 PM: Tewat (ጠዋት)
        // 12 PM - 6 PM: Ken (ከቀኑ)
        // 6 PM - 12 AM: Mishit (ከምሽቱ)
        // 12 AM - 6 AM: Lelit (ከሌሊቱ)
        
        
        if ($hour >= 6 && $hour < 12) {
            $label = "Tewat (ጠዋት)";
        } elseif ($hour >= 12 && $hour < 18) {
            $label = "Ken (ከቀኑ)";
        } elseif ($hour >= 18 && $hour < 24) {
            $label = "Mishit (ከምሽቱ)";
        } else {
            $label = "Lelit (ከሌሊቱ)";
        }
        
        $displayHour = $ethHour % 12;
        if($displayHour == 0) $displayHour = 12;
        
        return "$displayHour:00 $label";
    }
}
