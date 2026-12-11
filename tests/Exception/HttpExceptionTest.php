<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Exception;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Semaio\TrelloApi\Exception\HttpException;

/**
 * Class HttpExceptionTest.
 */
#[AllowMockObjectsWithoutExpectations]
class HttpExceptionTest extends TestCase
{
    /**
     */
    protected MockObject|RequestInterface $request;

    /**
     */
    protected ResponseInterface|MockObject $response;

    /**
     */
    protected HttpException $httpException;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->request = $this->createMock(RequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);

        $this->response
            ->method('getStatusCode')
            ->willReturn(500);

        $this->httpException = new HttpException(
            'message',
            $this->request,
            $this->response
        );
    }

    public function testGetRequest(): void
    {
        static::assertSame($this->request, $this->httpException->getRequest());
    }

    public function testGetResponse(): void
    {
        static::assertSame($this->response, $this->httpException->getResponse());
    }
}
