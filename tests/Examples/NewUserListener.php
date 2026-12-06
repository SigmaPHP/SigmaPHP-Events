<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Interfaces\ListenerInterface;
use SigmaPHP\Events\Tests\Examples\NewUserEvent;

/**
 * Fake -- New User Listener Class.
 */
class NewUserListener implements ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param object<NewUserEvent> $event
     * @return void
     */
    public function handle(object $event) : void
    {
        $user = $event->getOrder();

        echo "New user account was registered with username {$user->user} " .
             "and email {$user->email}";
    }
}
