<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Board;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-boards/
 */
class BoardMyPreferencesApi extends AbstractApi
{
    protected string $path = 'boards/#id#/myPrefs';

    /**
     * Set the position of cards created by email ("top" or "bottom").
     */
    public function setEmailPosition(string $id, string $position): array
    {
        $this->validateAllowedParameter(['top', 'bottom'], $position, 'position');

        return $this->put($this->getPath($id).'/emailPosition', [
            'value' => $position,
        ]);
    }

    /**
     * Set the list that cards created by email are added to.
     */
    public function setEmailList(string $id, string $value): array
    {
        return $this->put($this->getPath($id).'/idEmailList', [
            'value' => $value,
        ]);
    }

    /**
     * Show or hide the sidebar.
     */
    public function setShowSidebar(string $id, bool $value): array
    {
        return $this->put($this->getPath($id).'/showSidebar', [
            'value' => $value,
        ]);
    }

    /**
     * Show or hide the sidebar activity.
     */
    public function setShowSidebarActivity(string $id, bool $value): array
    {
        return $this->put($this->getPath($id).'/showSidebarActivity', [
            'value' => $value,
        ]);
    }

    /**
     * Show or hide the sidebar board actions.
     */
    public function setShowSidebarBoardActions(string $id, bool $value): array
    {
        return $this->put($this->getPath($id).'/showSidebarBoardActions', [
            'value' => $value,
        ]);
    }

    /**
     * Show or hide the sidebar members.
     */
    public function setShowSidebarMembers(string $id, bool $value): array
    {
        return $this->put($this->getPath($id).'/showSidebarMembers', [
            'value' => $value,
        ]);
    }
}
