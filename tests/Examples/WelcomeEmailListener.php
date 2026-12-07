<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Interfaces\ListenerInterface;
use SigmaPHP\Events\Tests\Examples\NewUserEvent;

/**
 * Fake -- Welcome Email Listener Class.
 */
class WelcomeEmailListener implements ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param object<NewUserEvent> $event
     * @return void
     */
    public function handle(object $event) : void
    {
        $user = $event->getUser();

        echo "Welcome email was sent to user: {$user->email}\n";
    }
}
