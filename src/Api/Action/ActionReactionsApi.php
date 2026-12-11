<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Action;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-actions/
 */
class ActionReactionsApi extends AbstractApi
{
    protected string $path = 'actions/#id#/reactions';

    /**
     * Get all reactions of a given action.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given reaction of a given action.
     */
    public function show(string $id, string $reactionId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($reactionId), $params);
    }

    /**
     * Add a reaction to a given action.
     *
     * @param array $data One of "shortName", "native" or "unified", optionally "skinVariation"
     *
     * @throws \Semaio\TrelloApi\Exception\MissingArgumentException
     */
    public function create(string $id, array $data): array
    {
        $this->validateAtLeastOneOf(['shortName', 'native', 'unified'], $data);

        return $this->postJson($this->getPath($id), $data);
    }

    /**
     * Remove a given reaction from a given action.
     */
    public function remove(string $id, string $reactionId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($reactionId));
    }

    /**
     * Get a summary of all reactions of a given action.
     */
    public function summary(string $id): array
    {
        return $this->get($this->getPath($id, 'actions/#id#/reactionsSummary'));
    }
}
