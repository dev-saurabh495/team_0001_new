<?php

namespace App\Providers;

use App\Models\User;
use App\Notifications\Team0001ActivityNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        /*
        |--------------------------------------------------------------------------
        | Member Login Notification
        |--------------------------------------------------------------------------
        */

        Event::listen(Login::class, function (Login $event) {

            $member = $event->user;

            $admins = User::role([
                'admin',
            ])->get();

            foreach ($admins as $admin) {

                $admin->notify(new Team0001ActivityNotification(
                    'Member Login',
                    $member->name . ' logged into Team 0001.',
                    'login',
                    null
                ));
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Member Logout Notification
        |--------------------------------------------------------------------------
        */

        Event::listen(Logout::class, function (Logout $event) {

            $member = $event->user;

            if (!$member) {
                return;
            }

            $admins = User::role([
                'admin',
            ])->get();

            foreach ($admins as $admin) {

                $admin->notify(new Team0001ActivityNotification(
                    'Member Logout',
                    $member->name . ' logged out of Team 0001.',
                    'logout',
                    null
                ));
            }
        });
    }
}
