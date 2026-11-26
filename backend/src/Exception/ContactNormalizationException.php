<?php

namespace App\Exception;

final class ContactNormalizationException extends \InvalidArgumentException
{
    public function __construct(
        public readonly string $field,
        string $message,
    ) {
        parent::__construct($message);
    }
}
