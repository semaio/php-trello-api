<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\SearchApi;

#[Group('unit')]
class SearchApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'search' => ['get', 'search', ['modelTypes' => 'cards', 'query' => 'foo'], static fn (SearchApi $api): array => $api->search('foo', ['modelTypes' => 'cards'])];
        yield 'members' => ['get', 'search/members', ['query' => 'foo'], static fn (SearchApi $api): array => $api->members('foo')];
    }

    protected function getApiClass(): string
    {
        return SearchApi::class;
    }
}
