<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Board;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-boards/
 */
class BoardPowerUpsApi extends AbstractApi
{
    protected string $path = 'boards/#id#/boardPlugins';

    /**
     * Get the Power-Ups enabled on a given board.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get the Power-Ups of a given board.
     *
     * @param string $filter One of "enabled", "available"
     */
    public function filter(string $id, string $filter = 'enabled'): array
    {
        $this->validateAllowedParameter(['enabled', 'available'], $filter, 'filter');

        return $this->get($this->getPath($id, 'boards/#id#/plugins'), [
            'filter' => $filter,
        ]);
    }

    /**
     * Enable a Power-Up on a given board.
     *
     * @deprecated The underlying Trello endpoint is deprecated
     */
    public function enable(string $id, string $pluginId): array
    {
        return $this->post($this->getPath($id), [
            'idPlugin' => $pluginId,
        ]);
    }

    /**
     * Disable a Power-Up on a given board.
     *
     * @deprecated The underlying Trello endpoint is deprecated
     */
    public function disable(string $id, string $pluginId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($pluginId));
    }
}
