<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api\Card;

use Semaio\TrelloApi\Api\AbstractApi;

/**
 * @see https://trello.com/docs/api/card
 *
 * Fully implemented.
 */
class CardLabelsApi extends AbstractApi
{
    protected string $path = 'cards/#id#/labels';

    /**
     * Set a given card's labels.
     *
     * @see https://trello.com/docs/api/card/#put-1-cards-card-id-or-shortlink-labels
     */
    public function set(string $id, array $labels): array
    {
        return $this->put($this->getPath($id, 'cards/#id#/idLabels'), [
            'value' => implode(',', $labels),
        ]);
    }

    /**
     * Remove a given label from a given card.
     *
     * @see https://trello.com/docs/api/card/#delete-1-cards-card-id-or-shortlink-labels-color
     */
    public function remove(string $id, string $label): array
    {
        return $this->delete($this->getPath($id, 'cards/#id#/idLabels').'/'.rawurlencode($label));
    }

    /**
     * Add an existing label to a given card.
     */
    public function add(string $id, string $labelId): array
    {
        return $this->post($this->getPath($id, 'cards/#id#/idLabels'), [
            'value' => $labelId,
        ]);
    }

    /**
     * Create a new label on the board of a given card and add it to the card.
     */
    public function create(string $id, ?string $color, ?string $name = null): array
    {
        return $this->post($this->getPath($id, 'cards/#id#/labels'), [
            'color' => $color,
            'name' => $name,
        ]);
    }
}
