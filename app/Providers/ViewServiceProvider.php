<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Category;
use App\Models\Repalce; 
use App\Models\SittingsGeneral;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $webInfo = Cache::remember('web_settings_general', now()->addMinutes(10), function () {
            return SittingsGeneral::first();
        });
        View::share('getWebInfo', $webInfo);

        View::composer('Webheader', function ($view) {
            $getNiti = collect();

            if (Auth::check()) {
                $userId = Auth::id();

                $getNiti = Cache::remember("user:{$userId}:unread_notifications", now()->addMinutes(5), function () use ($userId) {
                    return Repalce::where('user_id', $userId)
                        ->where('status', 'unread')
                        ->latest('id')
                        ->get();
                });
            }

            $view->with([
                'getNiti' => $getNiti,
            ]);
        });

        View::composer('WebFooter', function ($view) {
        });
    }

    public function register(): void
    {
        //
    }
}
