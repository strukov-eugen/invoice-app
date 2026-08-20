<?php

namespace App\Domain\Invoice\Exceptions;

class InvoiceUpdateConflictException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct(
            'Invoice was modified by another user. Please reload the invoice and try again.',
        );
    }
}