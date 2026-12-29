<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DummyJsonClient;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\Mappers\DummyJsonProductMapper;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

final class DummyJsonServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            DummyJsonClient::class,
            static fn (): DummyJsonClient => new DummyJsonClient(
                Http::baseUrl(
                    (string) config('integrations.dummy_json.base_url')
                )->acceptJson()->timeout(
                    (int) config('integrations.dummy_json.timeout')
                )->connectTimeout(
                    (int) config('integrations.dummy_json.connection_timeout')
                ),
            )
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
