<?php

namespace App\Actions;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowLogin
{
    Use AsAction;
    public function __invoke()
    {
        return view('auth.login');
    }
}
