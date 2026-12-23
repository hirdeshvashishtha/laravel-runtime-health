<?php
use Orchestra\Testbench\TestCase;
use RuntimeHealth\HealthServiceProvider;

class HealthTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [HealthServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('cache.default', 'array');
    }

    public function test_liveness_and_readiness(): void
    {
        $this->get('/health/live')->assertOk()->assertJson(['status' => 'alive']);
        $this->get('/health/ready')->assertOk()->assertJson(['status' => 'ready']);
    }

    public function test_database_failure_returns_503(): void
    {
        config(['database.default' => 'missing']);
        $this->get('/health/ready')->assertStatus(503);
        $this->get('/health/live')->assertOk();
    }
}
