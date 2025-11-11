<?php

if (!function_exists('formatDuration')) {
    function formatDuration($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        } else {
            if ($minutes == 0) {
                $minutes = 1; // Minimum display of 1 minute
            }
            return "{$minutes} min";
        }
    }
}

if (!function_exists('extractCountryCode')) {
    /**
     * Extract country code from flag URL
     */
    function extractCountryCode($url)
    {
        if (empty($url)) {
            return '';
        }

        // Extract the country code from URLs like:
        // https://flagcdn.com/es.svg
        // https://flagsapi.com/ES/flat/64.png
        if (preg_match('/\/([a-z]{2})\.(svg|png|jpg)/i', $url, $matches)) {
            return strtolower($matches[1]);
        }

        return '';
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date)
    {
        return \Carbon\Carbon::parse($date)->format('d M Y');
    }
}

if (!function_exists('format_date')) {
    /**
     * Format a date in a human-readable way
     */
    function format_date($date, $format = 'F j, Y')
    {
        if (!$date instanceof \DateTime) {
            $date = new \DateTime($date);
        }
        return $date->format($format);
    }
}

if (!function_exists('generate_unique_code')) {
    /**
     * Generate a unique code with prefix
     */
    function generate_unique_code($prefix = 'CODE', $length = 8)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = $prefix . '_';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $code;
    }
}

if (!function_exists('calculate_discount')) {
    /**
     * Calculate discount price
     */
    function calculate_discount($originalPrice, $discountPercent)
    {
        if ($discountPercent <= 0) {
            return $originalPrice;
        }

        $discountAmount = $originalPrice * ($discountPercent / 100);
        return $originalPrice - $discountAmount;
    }
}

if (!function_exists('get_user_initials')) {
    /**
     * Get user initials from name
     */
    function get_user_initials($name)
    {
        $names = explode(' ', $name);
        $initials = '';

        if (count($names) >= 2) {
            $initials = strtoupper(substr($names[0], 0, 1) . substr($names[count($names) - 1], 0, 1));
        } else {
            $initials = strtoupper(substr($name, 0, 2));
        }

        return $initials;
    }
}

if (!function_exists('is_admin_user')) {
    /**
     * Check if current user is admin
     */
    function is_admin_user()
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }
}

if (!function_exists('format_file_size')) {
    /**
     * Format file size to human readable format
     */
    function format_file_size($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return $bytes . ' byte';
        } else {
            return '0 bytes';
        }
    }
}