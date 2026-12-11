<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Board\BoardPowerUpsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class BoardPowerUpsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'boards/b1/boardPlugins', [], static fn (BoardPowerUpsApi $api): array => $api->all('b1')];
        yield 'filter' => ['get', 'boards/b1/plugins', ['filter' => 'available'], static fn (BoardPowerUpsApi $api): array => $api->filter('b1', 'available')];
        yield 'enable' => ['post', 'boards/b1/boardPlugins', ['idPlugin' => 'p1'], static fn (BoardPowerUpsApi $api): array => $api->enable('b1', 'p1')];
        yield 'disable' => ['delete', 'boards/b1/boardPlugins/p1', null, static fn (BoardPowerUpsApi $api): array => $api->disable('b1', 'p1')];
    }

    protected function getApiClass(): string
    {
        return BoardPowerUpsApi::class;
    }
}
