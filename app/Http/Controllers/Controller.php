<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function __invoke()
    {
        throw new \Exception('Not implemented');
    }
}
