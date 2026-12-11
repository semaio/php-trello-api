<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Card;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Card\CardLabelsApi;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class CardLabelsEndpointsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'add' => ['post', 'cards/c1/idLabels', ['value' => 'l1'], static fn (CardLabelsApi $api): array => $api->add('c1', 'l1')];
        yield 'create' => ['post', 'cards/c1/labels', ['color' => 'red', 'name' => 'Urgent'], static fn (CardLabelsApi $api): array => $api->create('c1', 'red', 'Urgent')];
    }

    protected function getApiClass(): string
    {
        return CardLabelsApi::class;
    }
}
