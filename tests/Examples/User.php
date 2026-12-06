<?php

namespace SigmaPHP\Events\Tests\Examples;

/**
 * Fake -- User Model Class.
 */
class User
{
    /**
     * User constructor.
     *
     * @param string $username
     * @param string $email
     */
    public function __construct(
        public string $username,
        public string $email
    ) {}
}
