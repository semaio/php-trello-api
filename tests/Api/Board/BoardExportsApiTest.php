<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Board;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Board\BoardExportsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class BoardExportsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'create' => ['post', 'boards/b1/exports', ['attachments' => true], static fn (BoardExportsApi $api): array => $api->create('b1', ['attachments' => true])];
        yield 'show' => ['get', 'boards/b1/exports/x1', null, static fn (BoardExportsApi $api): array => $api->show('b1', 'x1')];
        yield 'mostRecent' => ['get', 'boards/b1/exports/mostRecent', null, static fn (BoardExportsApi $api): array => $api->mostRecent('b1')];
        yield 'download' => ['get', 'boards/b1/exports/x1/download', null, static fn (BoardExportsApi $api): array => $api->download('b1', 'x1')];
        yield 'remove' => ['delete', 'boards/b1/exports/x1', null, static fn (BoardExportsApi $api): array => $api->remove('b1', 'x1')];
    }

    protected function getApiClass(): string
    {
        return BoardExportsApi::class;
    }
}
