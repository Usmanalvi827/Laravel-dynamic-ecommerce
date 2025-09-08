<?php

use App\Models\GeneralSetting;

if (!function_exists('get_genneral_setting')) {
    function get_genneral_setting()
    {
        return GeneralSetting::latest()->first();
    }
}
