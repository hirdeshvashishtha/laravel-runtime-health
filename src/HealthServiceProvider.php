<?php
namespace RuntimeHealth;

use Illuminate\Support\ServiceProvider;

class HealthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/runtime-health.php', 'runtime-health');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/health.php');
        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__ . '/../config/runtime-health.php' => config_path('runtime-health.php')], 'runtime-health-config');
        }
    }
}
