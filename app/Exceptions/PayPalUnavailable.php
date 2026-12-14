<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * The gateway is reachable but will not take payments right now.
 *
 * Carries a sentence written for the donor, separate from the technical detail
 * that belongs in the log.
 */
class PayPalUnavailable extends RuntimeException
{
    public function __construct(
        public readonly string $donorMessage,
        string $technical = '',
    ) {
        parent::__construct($technical !== '' ? $technical : $donorMessage);
    }
}
