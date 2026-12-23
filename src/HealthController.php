<?php
namespace RuntimeHealth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController
{
    public function live()
    {
        return response()->json(['status' => 'alive']);
    }

    public function ready()
    {
        try {
            if (config('runtime-health.database', true)) {
                DB::select('select 1');
            }
            if (config('runtime-health.cache', true)) {
                Cache::get('runtime-health-probe');
            }
        } catch (Throwable) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json(['status' => 'ready']);
    }
}
