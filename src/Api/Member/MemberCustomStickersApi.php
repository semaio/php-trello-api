<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberCustomStickersApi extends AbstractApi
{
    protected string $path = 'members/#id#/customStickers';

    /**
     * Get the custom stickers of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given custom sticker of a given member.
     */
    public function show(string $id, string $stickerId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($stickerId), $params);
    }

    /**
     * Upload a custom sticker for a given member.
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
     * Remove a given custom sticker of a given member.
     */
    public function remove(string $id, string $stickerId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($stickerId));
    }
}
