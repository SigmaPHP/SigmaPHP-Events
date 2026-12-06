<?php

namespace SigmaPHP\Events\Tests\Examples;

/**
 * Fake -- Order Model Class.
 */
class Order
{
    /**
     * Order constructor.
     *
     * @param string $user
     * @param float $total
     */
    public function __construct(
        public string $user,
        public float $total
    ) {}
}
