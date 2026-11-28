<?php

namespace App\Providers;

use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Models\UserAvailability;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
            if (request()->headers->get('x-forwarded-proto') === 'https') {
                request()->server->set('HTTPS', 'on');
            }
        }

        View::composer('*', function ($view) {
            // 1. Pending Shift Requests Count para sa Requests menu
            $pendingShiftCount = ShiftRequest::where('status', 'Pending Review')->count();

            // 2. Dynamic Conflict Count para sa Conflicts menu sa Sidebar
            $sidebarConflictCount = 0;
            if (auth()->check() && in_array(auth()->user()->role, ['manager', 'admin'])) {
                $shifts = Shift::with('user')->get();
                foreach ($shifts as $shift) {
                    $user = $shift->user;
                    if (!$user) {
                        continue;
                    }

                    $dayName = Carbon::parse($shift->date)->format('l');
                    $availability = UserAvailability::where('user_id', $user->id)
                        ->where('day_of_week', $dayName)
                        ->first();

                    if (($availability && !$availability->is_available) ||
                        ($availability && $availability->is_available && $availability->start_time && $availability->end_time && ($shift->start_time < $availability->start_time || $shift->end_time > $availability->end_time))) {
                        $sidebarConflictCount++;
                    }
                }
            }

            // I-pass ang duha ka variables sa tanang views
            $view->with(compact('pendingShiftCount', 'sidebarConflictCount'));
        });
    }
}