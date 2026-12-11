<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\CustomFieldApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;
use Semaio\TrelloApi\Exception\MissingArgumentException;

#[Group('unit')]
class CustomFieldApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'show' => ['get', 'customFields/c1', [], static fn (CustomFieldApi $api): array => $api->show('c1')];
        yield 'create' => ['postJson', 'customFields', ['idModel' => 'b1', 'name' => 'Prio', 'type' => 'list', 'modelType' => 'board', 'pos' => 'bottom'], static fn (CustomFieldApi $api): array => $api->create(['idModel' => 'b1', 'name' => 'Prio', 'type' => 'list'])];
        yield 'update' => ['putJson', 'customFields/c1', ['name' => 'x'], static fn (CustomFieldApi $api): array => $api->update('c1', ['name' => 'x'])];
        yield 'remove' => ['delete', 'customFields/c1', null, static fn (CustomFieldApi $api): array => $api->remove('c1')];
        yield 'getOptions' => ['get', 'customFields/c1/options', null, static fn (CustomFieldApi $api): array => $api->getOptions('c1')];
        yield 'getOption' => ['get', 'customFields/c1/options/o1', null, static fn (CustomFieldApi $api): array => $api->getOption('c1', 'o1')];
        yield 'addOption' => ['postJson', 'customFields/c1/options', ['value' => ['text' => 'High']], static fn (CustomFieldApi $api): array => $api->addOption('c1', ['value' => ['text' => 'High']])];
        yield 'removeOption' => ['delete', 'customFields/c1/options/o1', null, static fn (CustomFieldApi $api): array => $api->removeOption('c1', 'o1')];
    }

    #[Test]
    public function shouldNotCreateWithoutName(): void
    {
        $this->expectException(MissingArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('postJson');

        $api->create(['idModel' => 'b1', 'type' => 'text']);
    }

    #[Test]
    public function shouldNotCreateWithUnknownType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('postJson');

        $api->create(['idModel' => 'b1', 'name' => 'x', 'type' => 'foo']);
    }

    protected function getApiClass(): string
    {
        return CustomFieldApi::class;
    }
}
