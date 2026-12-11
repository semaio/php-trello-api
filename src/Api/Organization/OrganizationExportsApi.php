<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Organization;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-organizations/
 */
class OrganizationExportsApi extends AbstractApi
{
    protected string $path = 'organizations/#id#/exports';

    /**
     * Get the exports of a given organization.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Start a CSV export of a given organization.
     *
     * @param array $params Optionally "attachments" (bool)
     */
    public function create(string $id, array $params = []): array
    {
        return $this->post($this->getPath($id), $params);
    }
}
