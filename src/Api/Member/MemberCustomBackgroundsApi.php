<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberCustomBackgroundsApi extends AbstractApi
{
    protected string $path = 'members/#id#/customBoardBackgrounds';

    /**
     * Get the custom board backgrounds of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given board background of a given member.
     */
    public function show(string $id, string $backgroundId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($backgroundId), $params);
    }

    /**
     * Upload a new board background for a given member.
     *
     * @param string $file File contents
     */
    public function create(string $id, string $file): array
    {
        return $this->post($this->getPath($id), [
            'file' => $file,
        ]);
    }

    /**
     * Update a given board background of a given member.
     *
     * @param array $params Any of "brightness" (dark, light, unknown), "tile"
     */
    public function update(string $id, string $backgroundId, array $params): array
    {
        return $this->put($this->getPath($id).'/'.rawurlencode($backgroundId), $params);
    }

    /**
     * Remove a given board background of a given member.
     */
    public function remove(string $id, string $backgroundId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($backgroundId));
    }
}
