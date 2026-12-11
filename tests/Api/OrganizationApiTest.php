<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Organization\OrganizationBoardsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationExportsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationMembersApi;
use Semaio\TrelloApi\Api\Organization\OrganizationMembershipsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationTagsApi;
use Semaio\TrelloApi\Api\OrganizationApi;

#[AllowMockObjectsWithoutExpectations]
#[Group('unit')]
class OrganizationApiTest extends ApiTestCase
{
    #[Test]
    public function shouldShowOrganization(): void
    {
        $response = [
            'id' => '54744b094fef0c7d704ca379',
        ];

        $api = $this->getApiMock();
        $api->expects($this->once())
            ->method('get')
            ->with('organizations/54744b094fef0c7d704ca379')
            ->willReturn($response);

        static::assertEquals($response, $api->show('54744b094fef0c7d704ca379'));
    }

    #[Test]
    public function shouldGetOrganizationBoardsApiObject(): void
    {
        static::assertInstanceOf(OrganizationBoardsApi::class, $this->getApiMock()->boards());
    }

    #[Test]
    public function shouldGetOrganizationMembersApiObject(): void
    {
        static::assertInstanceOf(OrganizationMembersApi::class, $this->getApiMock()->members());
    }

    #[Test]
    public function shouldGetOrganizationMembershipsApiObject(): void
    {
        static::assertInstanceOf(OrganizationMembershipsApi::class, $this->getApiMock()->memberships());
    }

    #[Test]
    public function shouldGetOrganizationTagsApiObject(): void
    {
        static::assertInstanceOf(OrganizationTagsApi::class, $this->getApiMock()->tags());
    }

    #[Test]
    public function shouldGetOrganizationExportsApiObject(): void
    {
        static::assertInstanceOf(OrganizationExportsApi::class, $this->getApiMock()->exports());
    }

    protected function getApiClass(): string
    {
        return OrganizationApi::class;
    }
}
