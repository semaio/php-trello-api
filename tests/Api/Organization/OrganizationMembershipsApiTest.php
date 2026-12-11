<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Organization;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Organization\OrganizationMembershipsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class OrganizationMembershipsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'organizations/o1/memberships', ['filter' => 'admin'], static fn (OrganizationMembershipsApi $api): array => $api->all('o1', ['filter' => 'admin'])];
        yield 'show' => ['get', 'organizations/o1/memberships/ms1', [], static fn (OrganizationMembershipsApi $api): array => $api->show('o1', 'ms1')];
    }

    protected function getApiClass(): string
    {
        return OrganizationMembershipsApi::class;
    }
}
