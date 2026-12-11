<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\PluginApi;

#[Group('unit')]
class PluginApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'show' => ['get', 'plugins/p1', [], static fn (PluginApi $api): array => $api->show('p1')];
        yield 'update' => ['put', 'plugins/p1', ['name' => 'x'], static fn (PluginApi $api): array => $api->update('p1', ['name' => 'x'])];
        yield 'compliance' => ['get', 'plugins/p1/compliance/memberPrivacy', [], static fn (PluginApi $api): array => $api->getMemberPrivacyCompliance('p1')];
        yield 'createListing' => ['postJson', 'plugins/p1/listings', ['locale' => 'en'], static fn (PluginApi $api): array => $api->createListing('p1', ['locale' => 'en'])];
        yield 'updateListing' => ['putJson', 'plugins/p1/listings/l1', ['name' => 'x'], static fn (PluginApi $api): array => $api->updateListing('p1', 'l1', ['name' => 'x'])];
    }

    protected function getApiClass(): string
    {
        return PluginApi::class;
    }
}
