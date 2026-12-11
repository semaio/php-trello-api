<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Action;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Action\ActionReactionsApi;
use Semaio\TrelloApi\Exception\MissingArgumentException;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class ActionReactionsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'actions/a1/reactions', ['member' => true], static fn (ActionReactionsApi $api): array => $api->all('a1', ['member' => true])];
        yield 'show' => ['get', 'actions/a1/reactions/r1', [], static fn (ActionReactionsApi $api): array => $api->show('a1', 'r1')];
        yield 'create' => ['postJson', 'actions/a1/reactions', ['shortName' => 'thumbsup'], static fn (ActionReactionsApi $api): array => $api->create('a1', ['shortName' => 'thumbsup'])];
        yield 'remove' => ['delete', 'actions/a1/reactions/r1', null, static fn (ActionReactionsApi $api): array => $api->remove('a1', 'r1')];
        yield 'summary' => ['get', 'actions/a1/reactionsSummary', null, static fn (ActionReactionsApi $api): array => $api->summary('a1')];
    }

    #[Test]
    public function shouldNotCreateReactionWithoutEmoji(): void
    {
        $this->expectException(MissingArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('postJson');

        $api->create('a1', ['skinVariation' => '1F3FD']);
    }

    protected function getApiClass(): string
    {
        return ActionReactionsApi::class;
    }
}
