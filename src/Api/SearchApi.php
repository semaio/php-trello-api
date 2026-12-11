<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-search/
 */
class SearchApi extends AbstractApi
{
    public static array $fields = [];

    protected string $path = 'search';

    /**
     * Search Trello (boards, cards, members, organizations, actions).
     */
    public function search(string $query, array $params = []): array
    {
        $params['query'] = $query;

        return $this->get($this->getPath(), $params);
    }

    /**
     * Search for members.
     */
    public function members(string $query, array $params = []): array
    {
        $params['query'] = $query;

        return $this->get($this->getPath().'/members', $params);
    }
}
