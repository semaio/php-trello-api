<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Board;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-boards/
 */
class BoardMembershipsApi extends AbstractApi
{
    protected string $path = 'boards/#id#/memberships';

    /**
     * Get the memberships of a given board.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Update the type of a given membership of a given board.
     *
     * @param string $type One of "admin", "normal", "observer"
     */
    public function update(string $id, string $membershipId, string $type, array $params = []): array
    {
        $this->validateAllowedParameter(['admin', 'normal', 'observer'], $type, 'type');
        $params['type'] = $type;

        return $this->put($this->getPath($id).'/'.rawurlencode($membershipId), $params);
    }
}
