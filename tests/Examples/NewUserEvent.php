<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Event;
use SigmaPHP\Events\Tests\Examples\User;

/**
 * Fake -- New User Event Class.
 */
class NewUserEvent extends Event
{
    /**
     * NewUserEvent constructor.
     *
     * @param User $user
     */
    public function __construct(
        protected User $user,
    ) {}

    /**
     * Get user.
     *
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }
}
