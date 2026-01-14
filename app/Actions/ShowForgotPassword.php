<?php

namespace App\Actions;

use Lorisleiva\Actions\Concerns\AsAction;

class ShowForgotPassword
{
    use AsAction;

    public function handle()
    {
        return view('auth.forgot-password');
    }
}
