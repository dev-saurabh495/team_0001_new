<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['email', 'profile'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $googleId = $googleUser->getId();
            $email = Str::lower($googleUser->getEmail());

            $emailVerified = $googleUser->user['email_verified'] ?? false;

            if (!$googleId || !$email || !$emailVerified) {
                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Google account email could not be verified.',
                    ]);
            }

            $user = DB::transaction(function () use (
                $googleUser,
                $googleId,
                $email
            ) {
                // First check whether this Google account is already linked.
                $user = User::where('google_id', $googleId)
                    ->lockForUpdate()
                    ->first();

                if ($user) {
                    return $user;
                }

                // Otherwise find an existing account by verified email.
                $user = User::where('email', $email)
                    ->lockForUpdate()
                    ->first();

                if ($user) {
                    // Never replace another Google account's linked ID.
                    if (
                        $user->google_id &&
                        $user->google_id !== $googleId
                    ) {
                        throw new \RuntimeException(
                            'This email is already linked to another Google account.'
                        );
                    }

                    $user->google_id = $googleId;
                    $user->email_verified_at ??= now();
                    $user->save();

                    return $user;
                }

                // Create a new member automatically.
                $user = User::create([
                    'name' => $googleUser->getName() ?: 'Team 0001 Member',
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => Str::random(40),
                    'email_verified_at' => now(),
                ]);

                $user->assignRole('member');

                return $user;
            });

            Auth::login($user, true);

            request()->session()->regenerate();

            if ($user->hasAnyRole(['super-admin', 'admin', 'editor'])) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Google login failed. Please try again.',
                ]);
        }
    }
}
    