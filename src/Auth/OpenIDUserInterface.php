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

namespace Drewlabs\HttpGuard\Contracts;

interface OpenIDUserInterface
{
    /**
     * get the Subject Identifier (`sub` claim) of the authenticated user.
     *
     * @return string|int
     */
    public function getSubject();

    /**
     * get the full name or display name of the user (`name` claim).
     *
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * get the primary email address of the user (`email` claim).
     *
     * @return string|null
     */
    public function getEmail(): ?string;

    /**
     * retrieve all claims/attributes returned by the ID Token or UserInfo endpoint.
     *
     * @return array<string, mixed>
     */
    public function getClaims(): array;

    /**
     * get a specific claim value by key, returning a default value if missing.
     *
     * @param string $key
     * 
     * @param mixed|null $default
     * 
     * @return mixed
     */
    public function getClaim(string $key, $default = null);

    /**
     * get the list of OAuth2 / OIDC scopes granted to this user token.
     *
     * @return string[]
     */
    public function getScopes(): array;

    /**
     * check whether a specific scope is granted to the user token.
     *
     * @param string $scope
     * 
     * @return bool
     */
    public function hasScope(string $scope): bool;
}