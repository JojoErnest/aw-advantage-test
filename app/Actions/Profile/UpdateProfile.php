<?php

namespace App\Actions\Profile;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;


class UpdateProfile
{
    Use AsAction;
    
    public function __invoke(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = Auth::user();

        // Kalau email berubah → reset email_verified_at
        if ($request->email !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('status', 'profile-updated');
    }
}
