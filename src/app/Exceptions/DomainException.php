<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class DomainException extends Exception
{
    protected $code = 422;
}
