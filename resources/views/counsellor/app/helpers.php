<?php

use App\Models\Settings;
if (!function_exists('getSetting')) {

    function getSetting($key, $default = null)
    {
        try {
            return \App\Models\Settings::where('option_key', $key)
                ->value('option_value') ?? $default;
        } catch (\Exception $e) {
            return $default;
        }
    } 
}