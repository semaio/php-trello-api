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

/**
 * Entry point to the Trello REST API. Every method returns the API of the endpoint group of the same name.
 *
 * @see https://developer.atlassian.com/cloud/trello/rest/
 */
interface ClientInterface
{
    /**
     * Get the Trello client.
     */
    public function getTrelloClient(): TrelloClientInterface;

    public function actions(): ActionApi;

    public function applications(): ApplicationApi;

    public function batch(): BatchApi;

    public function boards(): BoardApi;

    public function cards(): CardApi;

    public function checklists(): ChecklistApi;

    public function customFields(): CustomFieldApi;

    public function emoji(): EmojiApi;

    public function enterprises(): EnterpriseApi;

    public function labels(): LabelApi;

    public function lists(): CardListApi;

    public function members(): MemberApi;

    public function notifications(): NotificationApi;

    public function organizations(): OrganizationApi;

    public function plugins(): PluginApi;

    public function search(): SearchApi;

    public function tokens(): TokenApi;

    public function webhooks(): WebhookApi;
}
