<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Organization;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-organizations/
 */
class OrganizationTagsApi extends AbstractApi
{
    protected string $path = 'organizations/#id#/tags';

    /**
     * Get the tags (collections) of a given organization.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Create a tag (collection) in a given organization.
     */
    public function create(string $id, string $name): array
    {
        return $this->post($this->getPath($id), [
            'name' => $name,
        ]);
    }

    /**
     * Remove a tag (collection) from a given organization.
     */
    public function remove(string $id, string $tagId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($tagId));
    }
}
