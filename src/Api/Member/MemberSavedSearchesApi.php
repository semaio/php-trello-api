<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberSavedSearchesApi extends AbstractApi
{
    protected string $path = 'members/#id#/savedSearches';

    /**
     * Get the saved searches of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given saved search of a given member.
     */
    public function show(string $id, string $searchId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($searchId), $params);
    }

    /**
     * Create a saved search for a given member.
     *
     * @param string|int|float $position "top", "bottom" or a positive number
     */
    public function create(string $id, string $name, string $query, string|int|float $position = 'bottom'): array
    {
        return $this->post($this->getPath($id), [
            'name' => $name,
            'query' => $query,
            'pos' => $position,
        ]);
    }

    /**
     * Update a given saved search of a given member.
     *
     * @param array $params Any of "name", "query", "pos"
     */
    public function update(string $id, string $searchId, array $params): array
    {
        return $this->put($this->getPath($id).'/'.rawurlencode($searchId), $params);
    }

    /**
     * Remove a given saved search of a given member.
     */
    public function remove(string $id, string $searchId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($searchId));
    }
}
