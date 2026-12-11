<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Organization;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-organizations/
 */
class OrganizationMembershipsApi extends AbstractApi
{
    protected string $path = 'organizations/#id#/memberships';

    /**
     * Get the memberships of a given organization.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get a given membership of a given organization.
     */
    public function show(string $id, string $membershipId, array $params = []): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($membershipId), $params);
    }
}
