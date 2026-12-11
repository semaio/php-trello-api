<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Board;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-boards/
 */
class BoardExportsApi extends AbstractApi
{
    protected string $path = 'boards/#id#/exports';

    /**
     * Start an export of a given board.
     *
     * @param array $params Any of "attachments", "attachment_age"
     */
    public function create(string $id, array $params = []): array
    {
        return $this->post($this->getPath($id), $params);
    }

    /**
     * Get the status of a given export.
     */
    public function show(string $id, string $exportId): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($exportId));
    }

    /**
     * Get the most recent successful export of a given board.
     */
    public function mostRecent(string $id): array
    {
        return $this->get($this->getPath($id).'/mostRecent');
    }

    /**
     * Download a given export.
     */
    public function download(string $id, string $exportId): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($exportId).'/download');
    }

    /**
     * Remove a given export.
     */
    public function remove(string $id, string $exportId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($exportId));
    }
}
