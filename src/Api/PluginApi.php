<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-plugins/
 */
class PluginApi extends AbstractApi
{
    public static array $fields = [];

    protected string $path = 'plugins';

    /**
     * Find a plugin (Power-Up) by id.
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Update a plugin (Power-Up).
     */
    public function update(string $id, array $params = []): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Get the member privacy compliance data of a given plugin.
     */
    public function getMemberPrivacyCompliance(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/compliance/memberPrivacy', $params);
    }

    /**
     * Create a listing for a given plugin.
     *
     * @param array $data Any of "name", "locale", "overview", "description"
     */
    public function createListing(string $id, array $data): array
    {
        return $this->postJson($this->getPath().'/'.rawurlencode($id).'/listings', $data);
    }

    /**
     * Update a listing of a given plugin.
     *
     * @param array $data Any of "name", "locale", "overview", "description"
     */
    public function updateListing(string $id, string $listingId, array $data): array
    {
        return $this->putJson($this->getPath().'/'.rawurlencode($id).'/listings/'.rawurlencode($listingId), $data);
    }
}
