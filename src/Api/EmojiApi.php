<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-emoji/
 */
class EmojiApi extends AbstractApi
{
    public static array $fields = [];

    protected string $path = 'emoji';

    /**
     * List all available emoji.
     */
    public function all(array $params = []): array
    {
        return $this->get($this->getPath(), $params);
    }
}
