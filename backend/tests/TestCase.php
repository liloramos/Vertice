<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;
use Tests\Support\TestDatabaseSafetyGuard;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        TestDatabaseSafetyGuard::assertPreBootstrapEnvironment();

        /** @var Application $app */
        $app = parent::createApplication();

        TestDatabaseSafetyGuard::assertResolvedApplication($app);

        foreach (['whatsapp.provider', 'ai.provider', 'ai.copilot.provider', 'delivery.maps.provider'] as $key) {
            if (config("chatbotcrm.$key") !== 'fake') {
                throw new \RuntimeException('A suíte exige provedores simulados.');
            }
        }
        \Illuminate\Support\Facades\Http::preventStrayRequests();

        return $app;
    }

    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }
}
