<?php

declare(strict_types=1);

/*
 * This file is part of the drewlabs namespace.
 *
 * (c) Sidoine Azandrew <azandrewdevelopper@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Drewlabs\Contracts\Support\Collections;

interface CollectionInterface extends \IteratorAggregate, Enumerable
{
    /**
     * Add an item to the collection based on key or value.
     *
     * @param mixed ...$args
     * 
     * @return static
     */
    public function add(...$args);

    /**
     * Copy all values from the source collection to the destination.
     *
     * @return static
     */
    public function addAll(self $values);

    /**
     * Get an item from the collection.
     *
     * @param mixed ...$args
     * 
     * @return mixed
     */
    public function get(...$args);

    /**
     * Remove an item from the collection instance.
     * 
     * @param mixed ...$args
     */
    public function remove(...$args): bool;

    /**
     * Flush the collection.
     */
    public function clear(): void;

    /**
     * Returns the size of the collection aka the total items
     * in the collection container.
     */
    public function size(): int;

    /**
     * Checks if the collection contains a specified key or value.
     * 
     * @param mixed ...$args
     */
    public function contains(...$args): bool;

    /**
     * Use {isEmpty} to check if the collection contains some
     * values or not.
     */
    public function isEmpty(): bool;

    /**
     * Serialize the instance into it array representation.
     */
    public function toArray(): array;

    /**
     * Returns the firt item in the collection matching user specify callback if any.
     *
     * @param callable|\Closure|null $callback
     * @param mixed|null             $default
     *
     * @return mixed
     */
    public function first($callback = null, $default = null);

    /**
     * Returns the last item in the collection.
     *
     * @return mixed
     */
    public function last();

    /**
     * Combine the user provided keys with the current collection values.
     *
     * @param array|\ArrayAccess|mixed $keys
     *
     * @return static
     */
    public function combine($keys);

    /**
     * Returns all the elements of the collection in their raw state.
     *
     * @return array
     */
    public function all();

    /**
     * Returns the number of elements in the collection.
     *
     * @return int
     */
    public function count();
}
