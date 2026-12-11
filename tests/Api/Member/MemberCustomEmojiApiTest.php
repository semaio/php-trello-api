<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\MemberCustomEmojiApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberCustomEmojiApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/customEmoji', [], static fn (MemberCustomEmojiApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/customEmoji/e1', [], static fn (MemberCustomEmojiApi $api): array => $api->show('me', 'e1')];
        yield 'create' => ['post', 'members/me/customEmoji', ['file' => 'data', 'name' => 'party'], static fn (MemberCustomEmojiApi $api): array => $api->create('me', 'data', 'party')];
    }

    protected function getApiClass(): string
    {
        return MemberCustomEmojiApi::class;
    }
}
