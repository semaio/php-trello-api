<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Api\Organization\OrganizationBoardsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationExportsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationMembersApi;
use Semaio\TrelloApi\Api\Organization\OrganizationMembershipsApi;
use Semaio\TrelloApi\Api\Organization\OrganizationTagsApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-organizations/
 */
class OrganizationApi extends AbstractApi
{
    /**
     * @see https://trello.com/docs/api/organization/#get-1-organizations-idorg-or-name-field
     */
    public static array $fields = [
        'name',
        'displayName',
        'desc',
        'descData',
        'idBoards',
        'invited',
        'invitations',
        'memberships',
        'prefs',
        'powerUps',
        'products',
        'billableMemberCount',
        'url',
        'website',
        'logoHash',
        'premiumFeatures',
    ];

    protected string $path = 'organizations';

    /**
     * Find an organization by id.
     *
     * @see https://trello.com/docs/api/organization/#get-1-organizations-idorg-or-name
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    public function boards(): OrganizationBoardsApi
    {
        return new OrganizationBoardsApi($this->client);
    }

    /**
     * Create an organization (workspace).
     *
     * @throws \Semaio\TrelloApi\Exception\MissingArgumentException
     */
    public function create(array $params): array
    {
        $this->validateRequiredParameters(['displayName'], $params);

        return $this->post($this->getPath(), $params);
    }

    /**
     * Update an organization (workspace).
     */
    public function update(string $id, array $params = []): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Remove an organization (workspace).
     */
    public function remove(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id));
    }

    /**
     * Get the actions of a given organization.
     */
    public function getActions(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/actions', $params);
    }

    /**
     * Get the organization scoped plugin data of a given organization.
     */
    public function getPluginData(string $id): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/pluginData');
    }

    /**
     * Check whether a given board has new billable guests for a given organization.
     */
    public function getNewBillableGuests(string $id, string $boardId): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/newBillableGuests/'.rawurlencode($boardId));
    }

    /**
     * Set the logo of a given organization.
     *
     * @param string $file File contents
     */
    public function setLogo(string $id, string $file): array
    {
        return $this->post($this->getPath().'/'.rawurlencode($id).'/logo', [
            'file' => $file,
        ]);
    }

    /**
     * Remove the logo of a given organization.
     */
    public function removeLogo(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/logo');
    }

    /**
     * Remove the associated Google Apps domain of a given organization.
     */
    public function removeAssociatedDomain(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/prefs/associatedDomain');
    }

    /**
     * Remove the email domain restriction on who can be invited to a given organization.
     */
    public function removeInviteRestriction(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/prefs/orgInviteRestrict');
    }

    public function members(): OrganizationMembersApi
    {
        return new OrganizationMembersApi($this->client);
    }

    public function memberships(): OrganizationMembershipsApi
    {
        return new OrganizationMembershipsApi($this->client);
    }

    public function tags(): OrganizationTagsApi
    {
        return new OrganizationTagsApi($this->client);
    }

    public function exports(): OrganizationExportsApi
    {
        return new OrganizationExportsApi($this->client);
    }
}
