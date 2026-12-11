PHP Trello API v1 client
========================

![tests](https://github.com/semaio/php-trello-api/workflows/run-tests/badge.svg?branch=master)

This library is based on the great [php-trello-api](https://github.com/cdaguerre/php-trello-api/) but updated and modernized for usage with PHP 8.5+ and any PSR-18 HTTP client (e.g. a modern version of Guzzle).

**Important:** Not all components have been thoroughly tested, especially the webhook behaviour.

## Installation

The recommended way is using [composer](http://getcomposer.org):

```bash
$ composer require semaio/php-trello-api
```

## Usage

Basic example for card creation:

```
namespace MyProject;
use Semaio\TrelloApi;

require 'vendor/autoload.php';


$client_builder = new TrelloApi\ClientBuilder();
$client         = $client_builder->build( $trello_api_key, $trello_api_token ); // Change $trello_api_key and $trello_api_token
$card = array(
    'name'   => 'Card subject',
    'desc'   => 'Card content',
    'pos'    => '1',
    'idList' => $list_id, // Set a list ID
    'labels' => array( $label ),
);
$client->cards()->create( $card );
```

## Available APIs

All endpoint groups of the [official Trello REST API](https://developer.atlassian.com/cloud/trello/rest/api-group-actions/) are available through the client:

| Trello API group | Client method |
|------------------|---------------|
| Actions (incl. reactions) | `$client->actions()` |
| Applications | `$client->applications()` |
| Batch | `$client->batch()` |
| Boards | `$client->boards()` |
| Cards | `$client->cards()` |
| Checklists | `$client->checklists()` |
| Custom Fields | `$client->customFields()` |
| Emoji | `$client->emoji()` |
| Enterprises | `$client->enterprises()` |
| Labels | `$client->labels()` |
| Lists | `$client->lists()` |
| Members | `$client->members()` |
| Notifications | `$client->notifications()` |
| Organizations (Workspaces) | `$client->organizations()` |
| Plugins (Power-Ups) | `$client->plugins()` |
| Search | `$client->search()` |
| Tokens | `$client->tokens()` |
| Webhooks | `$client->webhooks()` |

Nested resources are reachable through sub APIs, for example:

```php
$client->boards()->exports()->create($boardId);
$client->actions()->reactions()->create($actionId, ['shortName' => 'thumbsup']);
$client->cards()->setCustomFieldItem($cardId, $customFieldId, ['value' => ['text' => 'Hello']]);
$client->members()->boardStars()->create('me', $boardId);
$client->organizations()->members()->all($organizationId);
$client->search()->search('my query', ['modelTypes' => 'cards']);
$client->batch()->fetch(['/members/me', '/boards/'.$boardId]);
```

## Development

```bash
$ composer test      # run the test suite
$ composer cs-check  # check the coding standard
$ composer cs-fix    # fix the coding standard
```

## Support

If you encounter any problems or bugs, please create an issue on [GitHub](https://github.com/semaio/php-trello-api/issues).

## Contribution

Any contribution to the development of `php-trello-api` is highly welcome. The best possibility to provide any code is to open a [pull request on GitHub](https://help.github.com/articles/using-pull-requests).

## License

[MIT License](https://opensource.org/licenses/mit). See the [LICENSE.txt](LICENSE.txt) file for more details.
