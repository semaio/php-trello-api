<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Organization;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Organization\OrganizationMembersApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class OrganizationMembersApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'organizations/o1/members', [], static fn (OrganizationMembersApi $api): array => $api->all('o1')];
        yield 'invite' => ['put', 'organizations/o1/members', ['email' => 'jane@example.com', 'fullName' => 'Jane Doe', 'type' => 'normal'], static fn (OrganizationMembersApi $api): array => $api->invite('o1', 'jane@example.com', 'Jane Doe')];
        yield 'setType' => ['put', 'organizations/o1/members/m1', ['type' => 'admin'], static fn (OrganizationMembersApi $api): array => $api->setType('o1', 'm1', 'admin')];
        yield 'setDeactivated' => ['put', 'organizations/o1/members/m1/deactivated', ['value' => true], static fn (OrganizationMembersApi $api): array => $api->setDeactivated('o1', 'm1', true)];
        yield 'remove' => ['delete', 'organizations/o1/members/m1', null, static fn (OrganizationMembersApi $api): array => $api->remove('o1', 'm1')];
        yield 'removeFromAll' => ['delete', 'organizations/o1/members/m1/all', null, static fn (OrganizationMembersApi $api): array => $api->removeFromAll('o1', 'm1')];
    }

    #[Test]
    public function shouldNotSetUnknownType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('put');

        $api->setType('o1', 'm1', 'observer');
    }

    protected function getApiClass(): string
    {
        return OrganizationMembersApi::class;
    }
}
