<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Card;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Card\CardChecklistsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class CardCheckItemsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'showCheckItem' => ['get', 'cards/c1/checkItem/i1', [], static fn (CardChecklistsApi $api): array => $api->showCheckItem('c1', 'i1')];
        yield 'updateCheckItem' => ['put', 'cards/c1/checkItem/i1', ['state' => 'complete'], static fn (CardChecklistsApi $api): array => $api->updateCheckItem('c1', 'i1', ['state' => 'complete'])];
        yield 'removeCheckItem' => ['delete', 'cards/c1/checkItem/i1', null, static fn (CardChecklistsApi $api): array => $api->removeCheckItem('c1', 'i1')];
    }

    protected function getApiClass(): string
    {
        return CardChecklistsApi::class;
    }
}
