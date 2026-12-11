<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests\Api\Member;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Semaio\TrelloApi\Api\Member\MemberNotificationChannelSettingsApi;
use Semaio\TrelloApi\Exception\InvalidArgumentException;
use Semaio\TrelloApi\Tests\Api\ApiTestCase;

#[Group('unit')]
class MemberNotificationChannelSettingsApiTest extends ApiTestCase
{
    #[Test]
    #[DataProvider('provideApiCalls')]
    public function shouldSendRequest(string $httpMethod, string $path, ?array $parameters, callable $call): void
    {
        $this->assertApiCall($httpMethod, $path, $parameters, $call);
    }

    public static function provideApiCalls(): iterable
    {
        yield 'all' => ['get', 'members/me/notificationChannelSettings', [], static fn (MemberNotificationChannelSettingsApi $api): array => $api->all('me')];
        yield 'show' => ['get', 'members/me/notificationChannelSettings/email', null, static fn (MemberNotificationChannelSettingsApi $api): array => $api->show('me')];
        yield 'update' => ['putJson', 'members/me/notificationChannelSettings/email', ['blockedKeys' => ['notification_moved_card']], static fn (MemberNotificationChannelSettingsApi $api): array => $api->update('me', ['notification_moved_card'])];
    }

    #[Test]
    public function shouldNotUpdateWithUnknownBlockedKey(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $api = $this->getApiMock();
        $api->expects($this->never())->method('putJson');

        $api->update('me', ['notification_foo']);
    }

    protected function getApiClass(): string
    {
        return MemberNotificationChannelSettingsApi::class;
    }
}
