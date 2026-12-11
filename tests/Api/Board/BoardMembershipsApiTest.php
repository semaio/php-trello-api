<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Board\BoardMembershipsApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class BoardMembershipsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'boards/b1/memberships', ['filter' => 'admins'], static fn (BoardMembershipsApi $api): array => $api->all('b1', ['filter' => 'admins'])];
        yield 'update' => ['put', 'boards/b1/memberships/ms1', ['type' => 'admin'], static fn (BoardMembershipsApi $api): array => $api->update('b1', 'ms1', 'admin')];
    }

    #[Test]
    public function shouldNotUpdateWithUnknownType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('put');

        $api->update('b1', 'ms1', 'owner');
    }

    protected function getApiClass(): string
    {
        return BoardMembershipsApi::class;
    }
}
