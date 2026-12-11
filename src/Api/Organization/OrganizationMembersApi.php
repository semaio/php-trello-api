<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Organization;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-organizations/
 */
class OrganizationMembersApi extends AbstractApi
{
    protected string $path = 'organizations/#id#/members';

    /**
     * Get the members of a given organization.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Add a member to a given organization (or update their type) by email.
     *
     * @param string $type One of "admin", "normal"
     */
    public function invite(string $id, string $email, string $fullName, string $type = 'normal'): array
    {
        $this->validateAllowedParameter(['admin', 'normal'], $type, 'type');

        return $this->put($this->getPath($id), [
            'email' => $email,
            'fullName' => $fullName,
            'type' => $type,
        ]);
    }

    /**
     * Add a member to a given organization or update their type.
     *
     * @param string $type One of "admin", "normal"
     */
    public function setType(string $id, string $memberId, string $type): array
    {
        $this->validateAllowedParameter(['admin', 'normal'], $type, 'type');

        return $this->put($this->getPath($id).'/'.rawurlencode($memberId), [
            'type' => $type,
        ]);
    }

    /**
     * Deactivate or reactivate a member of a given organization.
     */
    public function setDeactivated(string $id, string $memberId, bool $deactivated): array
    {
        return $this->put($this->getPath($id).'/'.rawurlencode($memberId).'/deactivated', [
            'value' => $deactivated,
        ]);
    }

    /**
     * Remove a member from a given organization.
     */
    public function remove(string $id, string $memberId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($memberId));
    }

    /**
     * Remove a member from a given organization and from all of its boards.
     */
    public function removeFromAll(string $id, string $memberId): array
    {
        return $this->delete($this->getPath($id).'/'.rawurlencode($memberId).'/all');
    }
}
