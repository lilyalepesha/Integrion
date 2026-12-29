<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Modules\Integrations\Infrastructure\Exceptions\ProviderRequestFailed;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\ProductQuery;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DummyJsonClient;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:test')]
#[Description('Fetch a page of products from DummyJSON')]
class TestThirdPartyCommand extends Command
{
    public function __construct(
        private readonly DummyJsonClient $client,
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $page = $this->client->products(new ProductQuery(limit: 10, skip: 5));
        } catch (ProviderRequestFailed $exception) {
            $this->error(sprintf(
                '%s (connection: %s, transient failure: %s)',
                $exception->getMessage(),
                $exception->isConnectionFailure() ? 'yes' : 'no',
                $exception->isTransientFailure() ? 'yes' : 'no',
            ));

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Fetched %d of %d products',
            count($page->products),
            $page->total,
        ));

        return self::SUCCESS;
    }
}
