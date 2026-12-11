<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Organization;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Organization\OrganizationExportsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class OrganizationExportsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'organizations/o1/exports', [], static fn (OrganizationExportsApi $api): array => $api->all('o1')];
        yield 'create' => ['post', 'organizations/o1/exports', ['attachments' => false], static fn (OrganizationExportsApi $api): array => $api->create('o1', ['attachments' => false])];
    }

    protected function getApiClass(): string
    {
        return OrganizationExportsApi::class;
    }
}
