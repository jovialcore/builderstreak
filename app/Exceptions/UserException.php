<?php

namespace App\Exceptions;

use Exception;

class UserException extends Exception
{
    public function __construct($message = "Something went wrong. Please try again later")
    {
        parent::__construct($message);
    }
}
