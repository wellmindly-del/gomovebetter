<?php

if (!function_exists('get_setting')) {
    /**
     * Get setting value by key
     */
    function get_setting($key, $default = null)
    {
        $setting = \App\Models\Settings::where('option_key', $key)->first();
        return $setting ? $setting->option_value : $default;
    }
} 