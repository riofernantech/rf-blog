<?php

namespace App\Model;

use App\Helper\ValidationHelper;

abstract class Request
{
    protected ValidationHelper $validation;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    abstract public function validate(): void;
}