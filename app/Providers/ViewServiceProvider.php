<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {

            if (auth()->check()) {
                $notifyUsers = User::where('role', 'user')->get()->map(function ($user) {
                    $user->profile_url = $user->profile
                        ? asset($user->profile)
                        : asset('assets/upload/users/profile/default.png');

                    return $user;
                });

                $view->with('notifyUsers', $notifyUsers);
            } else {
                $view->with('notifyUsers', collect());
            }
        });
    }
}
