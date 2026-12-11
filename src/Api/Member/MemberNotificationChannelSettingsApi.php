<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Member;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-members/
 */
class MemberNotificationChannelSettingsApi extends AbstractApi
{
    public const array BLOCKED_KEYS = [
        'notification_comment_card',
        'notification_added_a_due_date',
        'notification_changed_due_date',
        'notification_card_due_soon',
        'notification_removed_from_card',
        'notification_added_attachment_to_card',
        'notification_created_card',
        'notification_moved_card',
        'notification_archived_card',
        'notification_unarchived_card',
    ];

    protected string $path = 'members/#id#/notificationChannelSettings';

    /**
     * Get the notification channel settings of a given member.
     */
    public function all(string $id, array $params = []): array
    {
        return $this->get($this->getPath($id), $params);
    }

    /**
     * Get the blocked notification keys of a given member on a given channel.
     */
    public function show(string $id, string $channel = 'email'): array
    {
        return $this->get($this->getPath($id).'/'.rawurlencode($channel));
    }

    /**
     * Update the blocked notification keys of a given member on a given channel.
     *
     * @param string[] $blockedKeys See self::BLOCKED_KEYS
     *
     * @throws \Semaio\TrelloApi\Exception\InvalidArgumentException
     */
    public function update(string $id, array $blockedKeys, string $channel = 'email'): array
    {
        $this->validateAllowedParameters(self::BLOCKED_KEYS, $blockedKeys, 'blockedKeys');

        return $this->putJson($this->getPath($id).'/'.rawurlencode($channel), [
            'blockedKeys' => array_values($blockedKeys),
        ]);
    }
}
