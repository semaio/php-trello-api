<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\MemberCustomStickersApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberCustomStickersApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/customStickers', [], static fn (MemberCustomStickersApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/customStickers/s1', [], static fn (MemberCustomStickersApi $api): array => $api->show('me', 's1')];
        yield 'create' => ['post', 'members/me/customStickers', ['file' => 'data'], static fn (MemberCustomStickersApi $api): array => $api->create('me', 'data')];
        yield 'remove' => ['delete', 'members/me/customStickers/s1', null, static fn (MemberCustomStickersApi $api): array => $api->remove('me', 's1')];
    }

    protected function getApiClass(): string
    {
        return MemberCustomStickersApi::class;
    }
}
