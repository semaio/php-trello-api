<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-applications/
 */
class ApplicationApi extends AbstractApi
{
    public static array $fields = [];

    protected string $path = 'applications';

    /**
     * Get the compliance data of a given application (by its API key).
     */
    public function getCompliance(string $key): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($key).'/compliance');
    }
}
