<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\MemberApi;

#[Group('unit')]
class MemberApiEndpointsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'tokens' => ['get', 'members/me/tokens', ['webhooks' => true], static fn (MemberApi $api): array => $api->getTokens('me', ['webhooks' => true])];
        yield 'dismiss' => ['post', 'members/me/oneTimeMessagesDismissed', ['value' => 'msg'], static fn (MemberApi $api): array => $api->dismissOneTimeMessage('me', 'msg')];
    }

    protected function getApiClass(): string
    {
        return MemberApi::class;
    }
}
