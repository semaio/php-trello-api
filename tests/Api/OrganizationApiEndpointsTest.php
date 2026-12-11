<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\OrganizationApi;
use Semaio\TrelloApi\Exception\MissingArgumentException;

#[Group('unit')]
class OrganizationApiEndpointsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'create' => ['post', 'organizations', ['displayName' => 'Acme'], static fn (OrganizationApi $api): array => $api->create(['displayName' => 'Acme'])];
        yield 'update' => ['put', 'organizations/o1', ['desc' => 'x'], static fn (OrganizationApi $api): array => $api->update('o1', ['desc' => 'x'])];
        yield 'remove' => ['delete', 'organizations/o1', null, static fn (OrganizationApi $api): array => $api->remove('o1')];
        yield 'actions' => ['get', 'organizations/o1/actions', [], static fn (OrganizationApi $api): array => $api->getActions('o1')];
        yield 'pluginData' => ['get', 'organizations/o1/pluginData', null, static fn (OrganizationApi $api): array => $api->getPluginData('o1')];
        yield 'newBillableGuests' => ['get', 'organizations/o1/newBillableGuests/b1', null, static fn (OrganizationApi $api): array => $api->getNewBillableGuests('o1', 'b1')];
        yield 'setLogo' => ['post', 'organizations/o1/logo', ['file' => 'data'], static fn (OrganizationApi $api): array => $api->setLogo('o1', 'data')];
        yield 'removeLogo' => ['delete', 'organizations/o1/logo', null, static fn (OrganizationApi $api): array => $api->removeLogo('o1')];
        yield 'removeAssociatedDomain' => ['delete', 'organizations/o1/prefs/associatedDomain', null, static fn (OrganizationApi $api): array => $api->removeAssociatedDomain('o1')];
        yield 'removeInviteRestriction' => ['delete', 'organizations/o1/prefs/orgInviteRestrict', null, static fn (OrganizationApi $api): array => $api->removeInviteRestriction('o1')];
    }

    #[Test]
    public function shouldNotCreateWithoutDisplayName(): void
    {
        $this->expectException(MissingArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('post');

        $api->create(['name' => 'acme']);
    }

    protected function getApiClass(): string
    {
        return OrganizationApi::class;
    }
}
