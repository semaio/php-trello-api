<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Api\Card\CardActionsApi;
use Semaio\TrelloApi\Api\Card\CardAttachmentsApi;
use Semaio\TrelloApi\Api\Card\CardChecklistsApi;
use Semaio\TrelloApi\Api\Card\CardLabelsApi;
use Semaio\TrelloApi\Api\Card\CardMembersApi;
use Semaio\TrelloApi\Api\Card\CardStickersApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/
 */
class CardApi extends AbstractApi
{
    /**
     * @see https://trello.com/docs/api/card/#get-1-cards-card-id-or-shortlink-field
     */
    public static array $fields = [
        'badges',
        'checkItemStates',
        'closed',
        'dateLastActivity',
        'desc',
        'descData',
        'due',
        'email',
        'idBoard',
        'idChecklists',
        'idLabels',
        'idList',
        'idMembers',
        'idMembersVoted',
        'idShort',
        'idAttachmentCover',
        'manualCoverAttachment',
        'name',
        'pos',
        'shortLink',
        'shortUrl',
        'subscribed',
        'url',
    ];

    protected string $path = 'cards';

    /**
     * Find a card by id.
     *
     * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/#api-cards-id-get
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Create a card.
     *
     * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/#api-cards-post
     *
     * @throws \Semaio\TrelloApi\Exception\MissingArgumentException
     */
    public function create(array $params = []): array
    {
        $this->validateRequiredParameters(['idList', 'name'], $params);

        if (!array_key_exists('due', $params)) {
            $params['due'] = null;
        }
        if (!array_key_exists('urlSource', $params)) {
            $params['urlSource'] = null;
        }

        return $this->post($this->getPath(), $params);
    }

    /**
     * Update a card.
     *
     * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/#api-cards-id-put
     */
    public function update(string $id, array $params = []): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Remove a card.
     *
     * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/#api-cards-id-delete
     */
    public function remove(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id));
    }

    /**
     * Set a given card's board.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-idboard
     */
    public function setBoard(string $id, string $boardId): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/idBoard', [
            'value' => $boardId,
        ]);
    }

    /**
     * Get a given card's board.
     *
     * @see https://developer.atlassian.com/cloud/trello/rest/api-group-cards/#api-cards-id-board-get
     */
    public function getBoard(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/board', $params);
    }

    /**
     * Get the field of a board of a given card.
     *
     * @see https://trello.com/docs/api/card/#get-1-cards-card-id-or-shortlink-board-field
     */
    public function getBoardField(string $id, string $field): array
    {
        $this->validateAllowedParameter(BoardApi::$fields, $field, 'field');

        return $this->get($this->getPath().'/'.rawurlencode($id).'/board/'.rawurlencode($field));
    }

    /**
     * Set a given card's list.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-idlist
     */
    public function setList(string $id, string $listId): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/idList', [
            'value' => $listId,
        ]);
    }

    /**
     * Get a given card's list.
     *
     * @see https://trello.com/docs/api/card/#get-1-cards-card-id-or-shortlink-list
     */
    public function getList(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/list', $params);
    }

    /**
     * Get the field of a list of a given card.
     *
     * @see https://trello.com/docs/api/card/#get-1-cards-card-id-or-shortlink-list-field
     */
    public function getListField(string $id, string $field): array
    {
        $this->validateAllowedParameter(CardListApi::$fields, $field, 'field');

        return $this->get($this->getPath().'/'.rawurlencode($id).'/list/'.rawurlencode($field));
    }

    /**
     * Set a given card's name.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-name
     */
    public function setName(string $id, string $name): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/name', [
            'value' => $name,
        ]);
    }

    /**
     * Set a given card's description.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-desc
     */
    public function setDescription(string $id, string $description): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/desc', [
            'value' => $description,
        ]);
    }

    /**
     * Set a given card's state.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-closed
     */
    public function setClosed(string $id, bool $closed = true): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/closed', [
            'value' => $closed,
        ]);
    }

    /**
     * Set a given card's due date.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-due
     */
    public function setDueDate(string $id, \DateTime $date): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/due', [
            'value' => $date,
        ]);
    }

    /**
     * Set a given card's position.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-pos
     */
    public function setPosition(string $id, string $position): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/pos', [
            'value' => $position,
        ]);
    }

    /**
     * Set a given card's position.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-pos
     */
    public function setPositionNumber(string $id, int $position): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/pos', [
            'value' => $position,
        ]);
    }

    /**
     * Set a given card's subscription state.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-subscribed
     */
    public function setSubscribed(string $id, bool $subscribed): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/subscribed', [
            'value' => $subscribed,
        ]);
    }

    public function actions(): CardActionsApi
    {
        return new CardActionsApi($this->client);
    }

    public function attachments(): CardAttachmentsApi
    {
        return new CardAttachmentsApi($this->client);
    }

    public function checklists(): CardChecklistsApi
    {
        return new CardChecklistsApi($this->client);
    }

    public function labels(): CardLabelsApi
    {
        return new CardLabelsApi($this->client);
    }

    public function members(): CardMembersApi
    {
        return new CardMembersApi($this->client);
    }

    public function stickers(): CardStickersApi
    {
        return new CardStickersApi($this->client);
    }

    /**
     * Get the shared plugin data of a given card.
     */
    public function getPluginData(string $id): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/pluginData');
    }

    /**
     * Get the custom field items of a given card.
     */
    public function getCustomFieldItems(string $id): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/customFieldItems');
    }

    /**
     * Set, update or clear the value of a custom field on a given card.
     *
     * @param array $data e.g. ['value' => ['text' => 'foo']], ['idValue' => '...'] or ['value' => ''] to clear
     */
    public function setCustomFieldItem(string $id, string $customFieldId, array $data): array
    {
        return $this->putJson($this->getPath().'/'.rawurlencode($id).'/customField/'.rawurlencode($customFieldId).'/item', $data);
    }

    /**
     * Set, update or clear the values of multiple custom fields on a given card.
     *
     * @param array[] $customFieldItems List of ['idCustomField' => '...', 'value' => [...]] or ['idCustomField' => '...', 'idValue' => '...']
     */
    public function setCustomFieldItems(string $id, array $customFieldItems): array
    {
        return $this->putJson($this->getPath().'/'.rawurlencode($id).'/customFields', [
            'customFieldItems' => array_values($customFieldItems),
        ]);
    }

    /**
     * Mark all notifications associated with a given card as read.
     */
    public function markAssociatedNotificationsRead(string $id): array
    {
        return $this->post($this->getPath().'/'.rawurlencode($id).'/markAssociatedNotificationsRead');
    }
}
