<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Api\Member\Board\MemberBoardBackgroundsApi;
use Semaio\TrelloApi\Api\Member\Board\MemberBoardStarsApi;
use Semaio\TrelloApi\Api\Member\MemberActionsApi;
use Semaio\TrelloApi\Api\Member\MemberBoardsApi;
use Semaio\TrelloApi\Api\Member\MemberCardsApi;
use Semaio\TrelloApi\Api\Member\MemberCustomBackgroundsApi;
use Semaio\TrelloApi\Api\Member\MemberCustomEmojiApi;
use Semaio\TrelloApi\Api\Member\MemberCustomStickersApi;
use Semaio\TrelloApi\Api\Member\MemberNotificationChannelSettingsApi;
use Semaio\TrelloApi\Api\Member\MemberNotificationsApi;
use Semaio\TrelloApi\Api\Member\MemberOrganizationsApi;
use Semaio\TrelloApi\Api\Member\MemberSavedSearchesApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberApi extends AbstractApi
{
    /**
     * @see https://trello.com/docs/api/member/#get-1-members-idmember-or-username-field
     */
    public static array $fields = [
        'avatarHash',
        'bio',
        'bioData',
        'confirmed',
        'fullName',
        'idPremOrgsAdmin',
        'initials',
        'memberType',
        'products',
        'status',
        'url',
        'username',
        'avatarSource',
        'email',
        'gravatarHash',
        'idBoards',
        'idBoardsPinned',
        'idOrganizations',
        'loginTypes',
        'newEmail',
        'oneTimeMessagesDismissed',
        'prefs',
        'status',
        'trophies',
        'uploadedAvatarHash',
        'premiumFeatures',
    ];

    protected string $path = 'members';

    /**
     * Find a member by id or username.
     *
     * @see https://trello.com/docs/api/member/index.html#get-1-members-idmember-or-username
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Update a member.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username
     */
    public function update(string $id, array $params = []): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Get a given member's deltas.
     *
     * @see https://trello.com/docs/api/member/#get-1-members-idmember-or-username-deltas
     */
    public function getDeltas(string $id, array $params = []): array
    {
        return $this->get($this->path.'/'.rawurlencode($id).'/deltas', $params);
    }

    /**
     * Set a given member's avatarSource.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username-avatarSource
     */
    public function setAvatarSource(string $id, string $avatarSource): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/avatarSource', [
            'value' => $avatarSource,
        ]);
    }

    /**
     * Set a given member's bio.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username-bio
     */
    public function setBio(string $id, string $bio): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/bio', [
            'value' => $bio,
        ]);
    }

    /**
     * Set a given member's full name.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username-fullname
     */
    public function setFullName(string $id, string $fullName): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/fullName', [
            'value' => $fullName,
        ]);
    }

    /**
     * Set a given member's initials.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username-initials
     */
    public function setInitials(string $id, string $initials): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/initials', [
            'value' => $initials,
        ]);
    }

    /**
     * Set a given member's username.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-username-username
     */
    public function setUsername(string $id, string $username): array
    {
        return $this->put($this->getPath().'/'.rawurlencode($id).'/username', [
            'value' => $username,
        ]);
    }

    /**
     * Set a given member's avatar.
     *
     * @see https://trello.com/docs/api/member/#put-1-members-idmember-or-avatar-avatar
     */
    public function setAvatar(string $id, string $file): array
    {
        return $this->post($this->getPath().'/'.rawurlencode($id).'/avatar', [
            'file' => $file,
        ]);
    }

    public function actions(): MemberActionsApi
    {
        return new MemberActionsApi($this->client);
    }

    public function boards(): MemberBoardsApi
    {
        return new MemberBoardsApi($this->client);
    }

    public function cards(): MemberCardsApi
    {
        return new MemberCardsApi($this->client);
    }

    public function notifications(): MemberNotificationsApi
    {
        return new MemberNotificationsApi($this->client);
    }

    public function organizations(): MemberOrganizationsApi
    {
        return new MemberOrganizationsApi($this->client);
    }

    public function customBackgrounds(): MemberCustomBackgroundsApi
    {
        return new MemberCustomBackgroundsApi($this->client);
    }

    public function customEmoji(): MemberCustomEmojiApi
    {
        return new MemberCustomEmojiApi($this->client);
    }

    public function customStickers(): MemberCustomStickersApi
    {
        return new MemberCustomStickersApi($this->client);
    }

    public function savedSearches(): MemberSavedSearchesApi
    {
        return new MemberSavedSearchesApi($this->client);
    }

    /**
     * Get the app tokens of a given member.
     */
    public function getTokens(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/tokens', $params);
    }

    /**
     * Dismiss a one-time message for a given member.
     */
    public function dismissOneTimeMessage(string $id, string $message): array
    {
        return $this->post($this->getPath().'/'.rawurlencode($id).'/oneTimeMessagesDismissed', [
            'value' => $message,
        ]);
    }

    public function boardBackgrounds(): MemberBoardBackgroundsApi
    {
        return new MemberBoardBackgroundsApi($this->client);
    }

    public function boardStars(): MemberBoardStarsApi
    {
        return new MemberBoardStarsApi($this->client);
    }

    public function notificationChannelSettings(): MemberNotificationChannelSettingsApi
    {
        return new MemberNotificationChannelSettingsApi($this->client);
    }
}
