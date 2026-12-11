<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\ApplicationApi;

#[Group('unit')]
class ApplicationApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'compliance' => ['get', 'applications/key1/compliance', null, static fn (ApplicationApi $api): array => $api->getCompliance('key1')];
    }

    protected function getApiClass(): string
    {
        return ApplicationApi::class;
    }
}
