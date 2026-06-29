<?php

namespace App\Http\Middleware;

require_once app_path('helpers.php');

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SetTimezone
{
    public function handle(Request $request, Closure $next)
    {
        $timezone = getSetting('timezone', config('app.timezone'));

        if ($timezone) {

            config(['app.timezone' => $timezone]);

            date_default_timezone_set($timezone);

            Carbon::setLocale(config('app.locale'));
        }

        return $next($request);
    }
}