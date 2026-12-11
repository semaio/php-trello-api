<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\BatchApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;

#[Group('unit')]
class BatchApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'fetch' => ['get', 'batch', ['urls' => '/members/me,/boards/b1'], static fn (BatchApi $api): array => $api->fetch(['/members/me', '/boards/b1'])];
    }

    #[Test]
    public function shouldNotFetchWithoutUrls(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('get');

        $api->fetch([]);
    }

    #[Test]
    public function shouldNotFetchMoreThanTenUrls(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('get');

        $api->fetch(array_fill(0, 11, '/members/me'));
    }

    protected function getApiClass(): string
    {
        return BatchApi::class;
    }
}
