<?php

namespace App\Actions\Profile;

use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;


class EditProfile
{
    use AsAction;
    public function __invoke()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }
}

