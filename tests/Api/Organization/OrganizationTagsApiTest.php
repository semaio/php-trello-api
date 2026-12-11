<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Organization;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Organization\OrganizationTagsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class OrganizationTagsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'organizations/o1/tags', [], static fn (OrganizationTagsApi $api): array => $api->all('o1')];
        yield 'create' => ['post', 'organizations/o1/tags', ['name' => 'Team'], static fn (OrganizationTagsApi $api): array => $api->create('o1', 'Team')];
        yield 'remove' => ['delete', 'organizations/o1/tags/t1', null, static fn (OrganizationTagsApi $api): array => $api->remove('o1', 't1')];
    }

    protected function getApiClass(): string
    {
        return OrganizationTagsApi::class;
    }
}
