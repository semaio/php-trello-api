<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\EmojiApi;

#[Group('unit')]
class EmojiApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'emoji', ['locale' => 'de'], static fn (EmojiApi $api): array => $api->all(['locale' => 'de'])];
    }

    protected function getApiClass(): string
    {
        return EmojiApi::class;
    }
}
