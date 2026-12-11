<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member\Board;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberBoardStarsApi extends AbstractApi
{
    protected string $path = 'members/#id#/boardStars';

    /**
     * Get the board stars of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given board star of a given member.
     */
    public function show(string $id, string $starId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($starId), $params);
    }

    /**
     * Star a board for a given member.
     *
     * @param string|int|float $position "top", "bottom" or a positive number
     */
    public function create(string $id, string $boardId, string|int|float $position = 'top'): array
    {
        return $this->post($this->getPath($id), [
            'idBoard' => $boardId,
            'pos' => $position,
        ]);
    }

    /**
     * Update the position of a given board star.
     *
     * @param string|int|float $position "top", "bottom" or a positive number
     */
    public function setPosition(string $id, string $starId, string|int|float $position): array
    {
        return $this->put($this->getPath($id).'/'.rawurlencode($starId), [
            'pos' => $position,
        ]);
    }

    /**
     * Unstar a board for a given member.
     */
    public function remove(string $id, string $starId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($starId));
    }
}
