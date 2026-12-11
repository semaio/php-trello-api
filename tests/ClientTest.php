<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Tests;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Semaio\TrelloApi\Api\ActionApi;
use Semaio\TrelloApi\Api\ApplicationApi;
use Semaio\TrelloApi\Api\BatchApi;
use Semaio\TrelloApi\Api\BoardApi;
use Semaio\TrelloApi\Api\CardApi;
use Semaio\TrelloApi\Api\CardListApi;
use Semaio\TrelloApi\Api\ChecklistApi;
use Semaio\TrelloApi\Api\CustomFieldApi;
use Semaio\TrelloApi\Api\EmojiApi;
use Semaio\TrelloApi\Api\EnterpriseApi;
use Semaio\TrelloApi\Api\LabelApi;
use Semaio\TrelloApi\Api\MemberApi;
use Semaio\TrelloApi\Api\NotificationApi;
use Semaio\TrelloApi\Api\OrganizationApi;
use Semaio\TrelloApi\Api\PluginApi;
use Semaio\TrelloApi\Api\SearchApi;
use Semaio\TrelloApi\Api\TokenApi;
use Semaio\TrelloApi\Api\WebhookApi;
use Semaio\TrelloApi\Client;
use Semaio\TrelloApi\Client\TrelloClientInterface;

#[AllowMockObjectsWithoutExpectations]
class ClientTest extends TestCase
{
    #[Test]
    public function it_can_create_client(): void
    {
        $client = Client::create($this->getTrelloClientMock());

        static::assertInstanceOf(Client::class, $client);
    }

    #[Test]
    public function it_can_retrieve_action_api(): void
    {
        static::assertInstanceOf(ActionApi::class, $this->getClient()->actions());
    }

    #[Test]
    public function it_can_retrieve_board_api(): void
    {
        static::assertInstanceOf(BoardApi::class, $this->getClient()->boards());
    }

    #[Test]
    public function it_can_retrieve_card_api(): void
    {
        static::assertInstanceOf(CardApi::class, $this->getClient()->cards());
    }

    #[Test]
    public function it_can_retrieve_checklist_api(): void
    {
        static::assertInstanceOf(ChecklistApi::class, $this->getClient()->checklists());
    }

    #[Test]
    public function it_can_retrieve_list_api(): void
    {
        static::assertInstanceOf(CardListApi::class, $this->getClient()->lists());
    }

    #[Test]
    public function it_can_retrieve_label_api(): void
    {
        static::assertInstanceOf(LabelApi::class, $this->getClient()->labels());
    }

    #[Test]
    public function it_can_retrieve_member_api(): void
    {
        static::assertInstanceOf(MemberApi::class, $this->getClient()->members());
    }

    #[Test]
    public function it_can_retrieve_notification_api(): void
    {
        static::assertInstanceOf(NotificationApi::class, $this->getClient()->notifications());
    }

    #[Test]
    public function it_can_retrieve_organization_api(): void
    {
        static::assertInstanceOf(OrganizationApi::class, $this->getClient()->organizations());
    }

    #[Test]
    public function it_can_retrieve_token_api(): void
    {
        static::assertInstanceOf(TokenApi::class, $this->getClient()->tokens());
    }

    #[Test]
    public function it_can_retrieve_webhook_api(): void
    {
        static::assertInstanceOf(WebhookApi::class, $this->getClient()->webhooks());
    }

    #[Test]
    public function it_can_retrieve_application_api(): void
    {
        static::assertInstanceOf(ApplicationApi::class, $this->getClient()->applications());
    }

    #[Test]
    public function it_can_retrieve_batch_api(): void
    {
        static::assertInstanceOf(BatchApi::class, $this->getClient()->batch());
    }

    #[Test]
    public function it_can_retrieve_custom_field_api(): void
    {
        static::assertInstanceOf(CustomFieldApi::class, $this->getClient()->customFields());
    }

    #[Test]
    public function it_can_retrieve_emoji_api(): void
    {
        static::assertInstanceOf(EmojiApi::class, $this->getClient()->emoji());
    }

    #[Test]
    public function it_can_retrieve_enterprise_api(): void
    {
        static::assertInstanceOf(EnterpriseApi::class, $this->getClient()->enterprises());
    }

    #[Test]
    public function it_can_retrieve_plugin_api(): void
    {
        static::assertInstanceOf(PluginApi::class, $this->getClient()->plugins());
    }

    #[Test]
    public function it_can_retrieve_search_api(): void
    {
        static::assertInstanceOf(SearchApi::class, $this->getClient()->search());
    }

    protected function getClient(): Client
    {
        return new Client($this->getTrelloClientMock());
    }

    protected function getTrelloClientMock(): MockObject|TrelloClientInterface
    {
        return $this->getMockBuilder(TrelloClientInterface::class)
            ->disableOriginalConstructor()
            ->getMock();
    }
}
