# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.0.0] - 2026-12-11

### Added

* New APIs: Applications, Batch, Custom Fields, Emoji, Enterprises, Plugins (Power-Ups) and Search (`$client->applications()`, `batch()`, `customFields()`, `emoji()`, `enterprises()`, `plugins()`, `search()`)
* Actions: reactions (`ActionApi::reactions()`)
* Boards: delete, custom field definitions, calendar/email key generation, organization tags, exports, memberships, "my preferences" and Power-Ups
* Cards: custom field items, plugin data, check items by card, adding/creating labels, voted members, marking associated notifications as read
* Checklists: get a single check item
* Members: board backgrounds, custom board backgrounds, board stars, custom emoji, custom stickers, saved searches, notification channel settings, tokens, dismissing one-time messages
* Notifications: `setAllRead()` accepts the `read` and `ids` parameters
* Organizations: create, update, delete, actions, plugin data, logo, preferences, billable guests, members, memberships, tags and exports
* `AbstractApi::postJson()` and `AbstractApi::putJson()` for endpoints that expect a JSON request body

### Changed

* **BREAKING:** The API accessors of `Client`/`ClientInterface` were renamed from `get<Name>Api()` to the name of the Trello endpoint group for a more fluent usage, e.g. `$client->cards()->show($id)`: `getActionApi()` → `actions()`, `getBoardApi()` → `boards()`, `getCardApi()` → `cards()`, `getCardListApi()` → `lists()`, `getChecklistApi()` → `checklists()`, `getLabelApi()` → `labels()`, `getMemberApi()` → `members()`, `getNotificationApi()` → `notifications()`, `getOrganizationApi()` → `organizations()`, `getTokenApi()` → `tokens()`, `getWebhookApi()` → `webhooks()`
* Support for PHP 8.5 and 8.6
* Updated development dependencies (PHPUnit 13, Symfony 7.4/8, PHP-CS-Fixer 3 replaces Easy Coding Standard); coding standard configuration moved to `.php-cs-fixer.dist.php`
* `BoardMembersApi::setRole()` now sends a `PUT` request as documented by Trello (was `POST`)

### Fixed

* Wrong base paths of `OrganizationBoardsApi` (`organization/` instead of `organizations/`), `MemberBoardBackgroundsApi` and `MemberBoardStarsApi` (`member/` instead of `members/`) and `MemberCustomBackgroundsApi` (`customBackgrounds` instead of `customBoardBackgrounds`)

### Removed

* Support for PHP versions older than PHP 8.5

## [2.0.0] - 2025-03-13

### Changed

* Support for PHP 8.2, 8.3, 8.4

### Removed

* Support for PHP versions older than PHP 8.2

## [1.3.0] - 2023-08-30

### Changed

* Compatibility with PHP 8.2 by [@H1X4Dev](https://github.com/H1X4Dev)
* Support parameters while filtering by [@H1X4Dev](https://github.com/H1X4Dev)
* Add ability to update a comment by [@H1X4Dev](https://github.com/H1X4Dev)

## [1.2.0] - 2023-04-03

### Added

* Docs: Basic example for card creation by [@nomanualdev](https://github.com/nomanualdev)

### Changed

* Compatibility with PHP 8.1 by [@Erev14](https://github.com/Erev14)

## [1.1.0] - 2022-05-20

### Added

* Allow PHP 8.0 by [@JoseVte](https://github.com/JoseVte)
* Add ability to see, create, modify or delete labels by [@JoseVte](https://github.com/JoseVte)
* Add ability to remove cards by [@JoseVte](https://github.com/JoseVte)

### Changed

* Fix label usage on card model [@JoseVte](https://github.com/JoseVte)

## [1.0.0] - 2020-06-18

### Added

* Initial release by [@therouv](https://github.com/therouv)
