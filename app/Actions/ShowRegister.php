<?php

namespace App\Actions;
use Lorisleiva\Actions\Concerns\AsAction;


class ShowRegister
{
    Use AsAction;
    public function __invoke()
    {
        return view('auth.register');
    }
}
