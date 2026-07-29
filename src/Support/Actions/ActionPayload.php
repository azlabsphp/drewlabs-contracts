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

namespace Drewlabs\Contracts\Support\Actions;

use Drewlabs\Contracts\Support\ArrayableInterface;

interface ActionPayload extends ArrayableInterface
{
    /**
     * returns the value wrapped by the payload object.
     *
     * @return mixed
     */
    public function value();

    /**
     * returns the payload as an array object.
     *
     * @return array
     */
    public function all();
}
