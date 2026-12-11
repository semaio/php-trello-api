<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\CardApi;

#[Group('unit')]
class CardApiEndpointsTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'pluginData' => ['get', 'cards/c1/pluginData', null, static fn (CardApi $api): array => $api->getPluginData('c1')];
        yield 'customFieldItems' => ['get', 'cards/c1/customFieldItems', null, static fn (CardApi $api): array => $api->getCustomFieldItems('c1')];
        yield 'setCustomFieldItem' => ['putJson', 'cards/c1/customField/cf1/item', ['value' => ['text' => 'foo']], static fn (CardApi $api): array => $api->setCustomFieldItem('c1', 'cf1', ['value' => ['text' => 'foo']])];
        yield 'setCustomFieldItems' => ['putJson', 'cards/c1/customFields', ['customFieldItems' => [['idCustomField' => 'cf1', 'idValue' => 'o1']]], static fn (CardApi $api): array => $api->setCustomFieldItems('c1', [['idCustomField' => 'cf1', 'idValue' => 'o1']])];
        yield 'markRead' => ['post', 'cards/c1/markAssociatedNotificationsRead', null, static fn (CardApi $api): array => $api->markAssociatedNotificationsRead('c1')];
    }

    protected function getApiClass(): string
    {
        return CardApi::class;
    }
}
