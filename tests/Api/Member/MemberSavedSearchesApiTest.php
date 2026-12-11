<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\MemberSavedSearchesApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberSavedSearchesApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/savedSearches', [], static fn (MemberSavedSearchesApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/savedSearches/s1', [], static fn (MemberSavedSearchesApi $api): array => $api->show('me', 's1')];
        yield 'create' => ['post', 'members/me/savedSearches', ['name' => 'Mine', 'query' => '@me', 'pos' => 'bottom'], static fn (MemberSavedSearchesApi $api): array => $api->create('me', 'Mine', '@me')];
        yield 'update' => ['put', 'members/me/savedSearches/s1', ['name' => 'x'], static fn (MemberSavedSearchesApi $api): array => $api->update('me', 's1', ['name' => 'x'])];
        yield 'remove' => ['delete', 'members/me/savedSearches/s1', null, static fn (MemberSavedSearchesApi $api): array => $api->remove('me', 's1')];
    }

    protected function getApiClass(): string
    {
        return MemberSavedSearchesApi::class;
    }
}
