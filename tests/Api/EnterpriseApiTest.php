<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\EnterpriseApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;

#[Group('unit')]
class EnterpriseApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'show' => ['get', 'enterprises/e1', ['fields' => 'name'], static fn (EnterpriseApi $api): array => $api->show('e1', ['fields' => 'name'])];
        yield 'auditlog' => ['get', 'enterprises/e1/auditlog', [], static fn (EnterpriseApi $api): array => $api->getAuditLog('e1')];
        yield 'admins' => ['get', 'enterprises/e1/admins', [], static fn (EnterpriseApi $api): array => $api->getAdmins('e1')];
        yield 'signupUrl' => ['get', 'enterprises/e1/signupUrl', [], static fn (EnterpriseApi $api): array => $api->getSignupUrl('e1')];
        yield 'users' => ['get', 'enterprises/e1/members/query', ['licensed' => true], static fn (EnterpriseApi $api): array => $api->getUsers('e1', ['licensed' => true])];
        yield 'members' => ['get', 'enterprises/e1/members', [], static fn (EnterpriseApi $api): array => $api->getMembers('e1')];
        yield 'member' => ['get', 'enterprises/e1/members/m1', [], static fn (EnterpriseApi $api): array => $api->getMember('e1', 'm1')];
        yield 'organizations' => ['get', 'enterprises/e1/organizations', [], static fn (EnterpriseApi $api): array => $api->getOrganizations('e1')];
        yield 'claimable' => ['get', 'enterprises/e1/claimableOrganizations', [], static fn (EnterpriseApi $api): array => $api->getClaimableOrganizations('e1')];
        yield 'pending' => ['get', 'enterprises/e1/pendingOrganizations', [], static fn (EnterpriseApi $api): array => $api->getPendingOrganizations('e1')];
        yield 'transferrable' => ['get', 'enterprises/e1/transferrable/organization/o1', null, static fn (EnterpriseApi $api): array => $api->getTransferrableOrganization('e1', 'o1')];
        yield 'transferrableBulk' => ['get', 'enterprises/e1/transferrable/bulk/o1,o2', null, static fn (EnterpriseApi $api): array => $api->getTransferrableOrganizations('e1', ['o1', 'o2'])];
        yield 'transfer' => ['put', 'enterprises/e1/organizations', ['idOrganization' => 'o1'], static fn (EnterpriseApi $api): array => $api->transferOrganization('e1', 'o1')];
        yield 'accept' => ['get', 'enterprises/e1/organizations/bulk/o1,o2', null, static fn (EnterpriseApi $api): array => $api->acceptOrganizations('e1', ['o1', 'o2'])];
        yield 'removeOrganization' => ['delete', 'enterprises/e1/organizations/o1', null, static fn (EnterpriseApi $api): array => $api->removeOrganization('e1', 'o1')];
        yield 'decline' => ['put', 'enterprises/e1/enterpriseJoinRequest/bulk', ['idOrganizations' => 'o1,o2'], static fn (EnterpriseApi $api): array => $api->declineJoinRequests('e1', ['o1', 'o2'])];
        yield 'createToken' => ['post', 'enterprises/e1/tokens', ['expiration' => '1day'], static fn (EnterpriseApi $api): array => $api->createToken('e1', '1day')];
        yield 'licensed' => ['put', 'enterprises/e1/members/m1/licensed', ['value' => true], static fn (EnterpriseApi $api): array => $api->setMemberLicensed('e1', 'm1', true)];
        yield 'deactivated' => ['put', 'enterprises/e1/members/m1/deactivated', ['value' => false], static fn (EnterpriseApi $api): array => $api->setMemberDeactivated('e1', 'm1', false)];
        yield 'addAdmin' => ['put', 'enterprises/e1/admins/m1', null, static fn (EnterpriseApi $api): array => $api->addAdmin('e1', 'm1')];
        yield 'removeAdmin' => ['delete', 'enterprises/e1/admins/m1', null, static fn (EnterpriseApi $api): array => $api->removeAdmin('e1', 'm1')];
    }

    #[Test]
    public function shouldNotCreateTokenWithUnknownExpiration(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('post');

        $api->createToken('e1', '2days');
    }

    #[Test]
    public function shouldNotAcceptEmptyOrganizationList(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('get');

        $api->acceptOrganizations('e1', []);
    }

    protected function getApiClass(): string
    {
        return EnterpriseApi::class;
    }
}
