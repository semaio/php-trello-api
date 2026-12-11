<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Exception\InvalidArgumentException;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-batch/
 */
class BatchApi extends AbstractApi
{
    public const int MAX_URLS = 10;

    public static array $fields = [];

    protected string $path = 'batch';

    /**
     * Run up to 10 GET requests in a single, batched API call.
     *
     * @param string[] $urls API routes, each beginning with a forward slash (e.g. "/members/me")
     *
     * @throws InvalidArgumentException
     */
    public function fetch(array $urls): array
    {
        if ($urls === [] || count($urls) > self::MAX_URLS) {
            throw new InvalidArgumentException(sprintf('The "urls" parameter must contain between 1 and %d routes.', self::MAX_URLS));
        }

        return $this->get($this->getPath(), [
            'urls' => implode(',', $urls),
        ]);
    }
}
