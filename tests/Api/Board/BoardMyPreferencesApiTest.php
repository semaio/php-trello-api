<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Board\BoardMyPreferencesApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class BoardMyPreferencesApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'emailPosition' => ['put', 'boards/b1/myPrefs/emailPosition', ['value' => 'top'], static fn (BoardMyPreferencesApi $api): array => $api->setEmailPosition('b1', 'top')];
        yield 'emailList' => ['put', 'boards/b1/myPrefs/idEmailList', ['value' => 'l1'], static fn (BoardMyPreferencesApi $api): array => $api->setEmailList('b1', 'l1')];
        yield 'showSidebar' => ['put', 'boards/b1/myPrefs/showSidebar', ['value' => true], static fn (BoardMyPreferencesApi $api): array => $api->setShowSidebar('b1', true)];
        yield 'showSidebarActivity' => ['put', 'boards/b1/myPrefs/showSidebarActivity', ['value' => false], static fn (BoardMyPreferencesApi $api): array => $api->setShowSidebarActivity('b1', false)];
        yield 'showSidebarBoardActions' => ['put', 'boards/b1/myPrefs/showSidebarBoardActions', ['value' => true], static fn (BoardMyPreferencesApi $api): array => $api->setShowSidebarBoardActions('b1', true)];
        yield 'showSidebarMembers' => ['put', 'boards/b1/myPrefs/showSidebarMembers', ['value' => true], static fn (BoardMyPreferencesApi $api): array => $api->setShowSidebarMembers('b1', true)];
    }

    #[Test]
    public function shouldNotSetUnknownEmailPosition(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('put');

        $api->setEmailPosition('b1', 'middle');
    }

    protected function getApiClass(): string
    {
        return BoardMyPreferencesApi::class;
    }
}
