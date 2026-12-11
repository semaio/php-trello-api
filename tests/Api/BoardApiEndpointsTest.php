<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\BoardApi;

#[Group('unit')]
class BoardApiEndpointsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'remove' => ['delete', 'boards/b1', null, static fn (BoardApi $api): array => $api->remove('b1')];
        yield 'customFields' => ['get', 'boards/b1/customFields', [], static fn (BoardApi $api): array => $api->getCustomFields('b1')];
        yield 'calendarKey' => ['post', 'boards/b1/calendarKey/generate', null, static fn (BoardApi $api): array => $api->generateCalendarKey('b1')];
        yield 'emailKey' => ['post', 'boards/b1/emailKey/generate', null, static fn (BoardApi $api): array => $api->generateEmailKey('b1')];
        yield 'addTag' => ['post', 'boards/b1/idTags', ['value' => 't1'], static fn (BoardApi $api): array => $api->addTag('b1', 't1')];
    }

    protected function getApiClass(): string
    {
        return BoardApi::class;
    }
}
