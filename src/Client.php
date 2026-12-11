<?php

declare(strict_types=1);

namespace Semaio\TrelloApi;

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
use Semaio\TrelloApi\Client\TrelloClientInterface;

class Client implements ClientInterface
{
    public function __construct(
        private readonly TrelloClientInterface $trelloClient
    ) {
    }

    public static function create(TrelloClientInterface $trelloClient): ClientInterface
    {
        return new self($trelloClient);
    }

    public function getTrelloClient(): TrelloClientInterface
    {
        return $this->trelloClient;
    }

    public function actions(): ActionApi
    {
        return new ActionApi($this->trelloClient);
    }

    public function applications(): ApplicationApi
    {
        return new ApplicationApi($this->trelloClient);
    }

    public function batch(): BatchApi
    {
        return new BatchApi($this->trelloClient);
    }

    public function boards(): BoardApi
    {
        return new BoardApi($this->trelloClient);
    }

    public function cards(): CardApi
    {
        return new CardApi($this->trelloClient);
    }

    public function checklists(): ChecklistApi
    {
        return new ChecklistApi($this->trelloClient);
    }

    public function customFields(): CustomFieldApi
    {
        return new CustomFieldApi($this->trelloClient);
    }

    public function emoji(): EmojiApi
    {
        return new EmojiApi($this->trelloClient);
    }

    public function enterprises(): EnterpriseApi
    {
        return new EnterpriseApi($this->trelloClient);
    }

    public function labels(): LabelApi
    {
        return new LabelApi($this->trelloClient);
    }

    public function lists(): CardListApi
    {
        return new CardListApi($this->trelloClient);
    }

    public function members(): MemberApi
    {
        return new MemberApi($this->trelloClient);
    }

    public function notifications(): NotificationApi
    {
        return new NotificationApi($this->trelloClient);
    }

    public function organizations(): OrganizationApi
    {
        return new OrganizationApi($this->trelloClient);
    }

    public function plugins(): PluginApi
    {
        return new PluginApi($this->trelloClient);
    }

    public function search(): SearchApi
    {
        return new SearchApi($this->trelloClient);
    }

    public function tokens(): TokenApi
    {
        return new TokenApi($this->trelloClient);
    }

    public function webhooks(): WebhookApi
    {
        return new WebhookApi($this->trelloClient);
    }
}
