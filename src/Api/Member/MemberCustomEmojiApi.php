<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberCustomEmojiApi extends AbstractApi
{
    protected string $path = 'members/#id#/customEmoji';

    /**
     * Get the custom emoji of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given custom emoji of a given member.
     */
    public function show(string $id, string $emojiId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($emojiId), $params);
    }

    /**
     * Create a custom emoji for a given member.
     *
     * @param string $file File contents
     * @param string $name Name of the emoji (2 to 64 characters)
     */
    public function create(string $id, string $file, string $name): array
    {
        return $this->post($this->getPath($id), [
            'file' => $file,
            'name' => $name,
        ]);
    }
}
