<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\Board\MemberBoardStarsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberBoardStarsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/boardStars', [], static fn (MemberBoardStarsApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/boardStars/s1', [], static fn (MemberBoardStarsApi $api): array => $api->show('me', 's1')];
        yield 'create' => ['post', 'members/me/boardStars', ['idBoard' => 'b1', 'pos' => 'top'], static fn (MemberBoardStarsApi $api): array => $api->create('me', 'b1')];
        yield 'setPosition' => ['put', 'members/me/boardStars/s1', ['pos' => 2], static fn (MemberBoardStarsApi $api): array => $api->setPosition('me', 's1', 2)];
        yield 'remove' => ['delete', 'members/me/boardStars/s1', null, static fn (MemberBoardStarsApi $api): array => $api->remove('me', 's1')];
    }

    protected function getApiClass(): string
    {
        return MemberBoardStarsApi::class;
    }
}
