<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Exception\InvalidArgumentException;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-enterprises/
 */
class EnterpriseApi extends AbstractApi
{
    public static array $fields = [];

    protected string $path = 'enterprises';

    /**
     * Find an enterprise by id.
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Get the audit log of a given enterprise.
     */
    public function getAuditLog(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/auditlog', $params);
    }

    /**
     * Get the admin members of a given enterprise.
     */
    public function getAdmins(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/admins', $params);
    }

    /**
     * Get the signup URL of a given enterprise.
     */
    public function getSignupUrl(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/signupUrl', $params);
    }

    /**
     * Get the users of a given enterprise (cursor paginated, 100 per page).
     */
    public function getUsers(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/members/query', $params);
    }

    /**
     * Get the members of a given enterprise.
     */
    public function getMembers(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/members', $params);
    }

    /**
     * Get a member of a given enterprise.
     */
    public function getMember(string $id, string $memberId, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/members/'.rawurlencode($memberId), $params);
    }

    /**
     * Get the organizations of a given enterprise.
     */
    public function getOrganizations(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/organizations', $params);
    }

    /**
     * Get the organizations that are claimable by a given enterprise.
     */
    public function getClaimableOrganizations(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/claimableOrganizations', $params);
    }

    /**
     * Get the organizations that are pending for a given enterprise.
     */
    public function getPendingOrganizations(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/pendingOrganizations', $params);
    }

    /**
     * Check whether a given organization can be transferred to a given enterprise.
     */
    public function getTransferrableOrganization(string $id, string $organizationId): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/transferrable/organization/'.rawurlencode($organizationId));
    }

    /**
     * Check whether the given organizations can be transferred to a given enterprise.
     *
     * @param string[] $organizationIds
     */
    public function getTransferrableOrganizations(string $id, array $organizationIds): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/transferrable/bulk/'.$this->implodeIds($organizationIds));
    }

    /**
     * Transfer a given organization to a given enterprise.
     */
    public function transferOrganization(string $id, string $organizationId): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/organizations', [
            'idOrganization' => $organizationId,
        ]);
    }

    /**
     * Accept the given organizations into a given enterprise (bulk).
     *
     * @param string[] $organizationIds
     */
    public function acceptOrganizations(string $id, array $organizationIds): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/organizations/bulk/'.$this->implodeIds($organizationIds));
    }

    /**
     * Remove a given organization from a given enterprise.
     */
    public function removeOrganization(string $id, string $organizationId): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/organizations/'.rawurlencode($organizationId));
    }

    /**
     * Decline the enterprise join requests of the given organizations.
     *
     * @param string[] $organizationIds
     */
    public function declineJoinRequests(string $id, array $organizationIds): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/enterpriseJoinRequest/bulk', [
            'idOrganizations' => $this->implodeIds($organizationIds),
        ]);
    }

    /**
     * Create an auth token for a given enterprise.
     *
     * @param string $expiration One of "1hour", "1day", "30days", "never"
     */
    public function createToken(string $id, string $expiration = 'never'): array
    {
        $this->validateAllowedParameter(['1hour', '1day', '30days', 'never'], $expiration, 'expiration');

        return $this->post($this->getPath().'/'.rawurlencode($id).'/tokens', [
            'expiration' => $expiration,
        ]);
    }

    /**
     * Grant or revoke the enterprise license of a given member.
     */
    public function setMemberLicensed(string $id, string $memberId, bool $licensed): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/members/'.rawurlencode($memberId).'/licensed', [
            'value' => $licensed,
        ]);
    }

    /**
     * Deactivate or reactivate a member of a given enterprise.
     */
    public function setMemberDeactivated(string $id, string $memberId, bool $deactivated, array $params = []): array
    {
        $params['value'] = $deactivated;

        return $this->put($this->getPath().'/'.rawurlencode($id).'/members/'.rawurlencode($memberId).'/deactivated', $params);
    }

    /**
     * Make a given member an admin of a given enterprise.
     */
    public function addAdmin(string $id, string $memberId): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/admins/'.rawurlencode($memberId));
    }

    /**
     * Remove a given member as admin from a given enterprise.
     */
    public function removeAdmin(string $id, string $memberId): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/admins/'.rawurlencode($memberId));
    }

    /**
     * @param string[] $ids
     *
     * @throws InvalidArgumentException
     */
    private function implodeIds(array $ids): string
    {
        if ($ids === []) {
            throw new InvalidArgumentException('You must specify at least one organization id.');
        }

        return implode(',', array_map(rawurlencode(...), $ids));
    }
}
