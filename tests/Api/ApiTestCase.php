<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Semaio\TrelloApi\Client\TrelloClientInterface;

abstract class ApiTestCase extends TestCase
{
    protected string $fakeId = '5461efc60872da1eca5bf45c';

    protected string $fakeParentId = '5461efc60872da1eca5bf45d';

    abstract protected function getApiClass();

    protected function fakeId($model = 'any'): string
    {
        return md5($model);
    }

    protected function getPath(): array|string|null
    {
        return preg_replace('/\#id\#/', $this->fakeParentId, $this->apiPath);
    }

    /**
     * Assert that the given API call triggers exactly one request with the given method, path and (optionally) parameters.
     *
     * @param callable(object): array $call
     */
    protected function assertApiCall(string $httpMethod, string $expectedPath, ?array $expectedParameters, callable $call): void
    {
        $response = ['response'];

        $api = $this->getApiMock();
        $invocation = $api->expects($this->once())->method($httpMethod);
        if ($expectedParameters === null) {
            $invocation->with($expectedPath);
        } else {
            $invocation->with($expectedPath, $expectedParameters);
        }
        $invocation->willReturn($response);

        static::assertSame($response, $call($api));
    }

    protected function getApiMock(): MockObject
    {
        $mock = $this->createStub(TrelloClientInterface::class);

        return $this->getMockBuilder($this->getApiClass())
            ->onlyMethods(['get', 'head', 'post', 'postJson', 'postRaw', 'patch', 'delete', 'put', 'putJson'])
            ->setConstructorArgs([$mock])
            ->getMock();
    }
}
