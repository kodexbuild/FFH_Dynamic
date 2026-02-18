<?php

namespace App\Providers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share dashboard data with specific views
        View::composer(['components.dashboard-header', 'user.*'], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                $totalSpent = Cache::remember("user.{$user->id}.total_spent", 300, function () use ($user) {
                    return Transaction::where('user_id', $user->id)
                        ->whereIn('transaction_type', ['pin_purchase', 'data_purchase', 'airtime_purchase', 'bill_payment'])
                        ->where('status', 'successful')
                        ->sum('amount');
                });

                $view->with([
                    'userBalance' => $user->balance,
                    'totalSpent' => $totalSpent,
                    'today' => Carbon::now()->format('D, jS F Y'),
                ]);
            }
        });
    }
}
