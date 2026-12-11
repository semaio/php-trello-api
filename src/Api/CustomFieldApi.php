<?php

declare(strict_types=1);

namespace Semaio\TrelloApi\Api;

use Semaio\TrelloApi\Exception\InvalidArgumentException;

/**
 * @see https://developer.atlassian.com/cloud/trello/rest/api-group-customfields/
 */
class CustomFieldApi extends AbstractApi
{
    public const array TYPES = ['checkbox', 'list', 'number', 'text', 'date'];

    public static array $fields = [];

    protected string $path = 'customFields';

    /**
     * Find a custom field definition by id.
     */
    public function show(string $id, array $params = []): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id), $params);
    }

    /**
     * Create a custom field definition on a board.
     *
     * @throws \Semaio\TrelloApi\Exception\MissingArgumentException
     * @throws InvalidArgumentException
     */
    public function create(array $data): array
    {
        $data['modelType'] ??= 'board';
        $data['pos'] ??= 'bottom';
        $this->validateRequiredParameters(['idModel', 'modelType', 'name', 'type', 'pos'], $data);

        if (!in_array($data['type'], self::TYPES, true)) {
            throw new InvalidArgumentException(sprintf('The "type" parameter must be one of "%s".', implode(', ', self::TYPES)));
        }

        return $this->postJson($this->getPath(), $data);
    }

    /**
     * Update a custom field definition.
     *
     * @param array $data Any of "name", "pos", "display/cardFront"
     */
    public function update(string $id, array $data): array
    {
        return $this->putJson($this->getPath().'/'.rawurlencode($id), $data);
    }

    /**
     * Remove a custom field definition.
     */
    public function remove(string $id): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id));
    }

    /**
     * Get the options of a given dropdown custom field.
     */
    public function getOptions(string $id): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/options');
    }

    /**
     * Get an option of a given dropdown custom field.
     */
    public function getOption(string $id, string $optionId): array
    {
        return $this->get($this->getPath().'/'.rawurlencode($id).'/options/'.rawurlencode($optionId));
    }

    /**
     * Add an option to a given dropdown custom field.
     *
     * @param array $data e.g. ['value' => ['text' => 'High'], 'color' => 'red', 'pos' => 'bottom']
     */
    public function addOption(string $id, array $data): array
    {
        return $this->postJson($this->getPath().'/'.rawurlencode($id).'/options', $data);
    }

    /**
     * Remove an option from a given dropdown custom field.
     */
    public function removeOption(string $id, string $optionId): array
    {
        return $this->delete($this->getPath().'/'.rawurlencode($id).'/options/'.rawurlencode($optionId));
    }
}
