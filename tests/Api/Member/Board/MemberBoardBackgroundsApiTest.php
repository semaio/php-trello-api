<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\Board\MemberBoardBackgroundsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberBoardBackgroundsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/boardBackgrounds', [], static fn (MemberBoardBackgroundsApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/boardBackgrounds/bg1', [], static fn (MemberBoardBackgroundsApi $api): array => $api->show('me', 'bg1')];
        yield 'create' => ['post', 'members/me/boardBackgrounds', ['file' => 'data'], static fn (MemberBoardBackgroundsApi $api): array => $api->create('me', 'data')];
        yield 'update' => ['put', 'members/me/boardBackgrounds/bg1', ['tile' => true], static fn (MemberBoardBackgroundsApi $api): array => $api->update('me', 'bg1', ['tile' => true])];
        yield 'remove' => ['delete', 'members/me/boardBackgrounds/bg1', null, static fn (MemberBoardBackgroundsApi $api): array => $api->remove('me', 'bg1')];
    }

    protected function getApiClass(): string
    {
        return MemberBoardBackgroundsApi::class;
    }
}
