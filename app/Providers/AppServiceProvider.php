<?php

namespace App\Providers;

use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Models\UserAvailability;
use App\Support\BranchContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
            if (request()->headers->get('x-forwarded-proto') === 'https') {
                request()->server->set('HTTPS', 'on');
            }
        }

        View::composer('*', function ($view) {
            $pendingShiftCount = 0;
            $sidebarConflictCount = 0;

            try {
                if (Schema::hasTable('shift_requests')) {
                    $pendingShiftCount = ShiftRequest::where('status', 'Pending Review')->count();
                }

                if (
                    auth()->check()
                    && in_array(auth()->user()->role, ['manager', 'admin'])
                    && Schema::hasTable('shifts')
                    && Schema::hasTable('user_availabilities')
                ) {
                    $activeBranch = BranchContext::activeBranch();
                    $shifts = BranchContext::scopeShifts(Shift::with('user'), $activeBranch)->get();

                    foreach ($shifts as $shift) {
                        if (!$shift->user || !$shift->date) {
                            continue;
                        }

                        $dayName = Carbon::parse($shift->date)->format('l');
                        $availability = UserAvailability::where('user_id', $shift->user->id)
                            ->where('day_of_week', $dayName)
                            ->first();

                        if (!$availability) {
                            continue;
                        }

                        $unavailableDay = !$availability->is_available;
                        $outsideWindow = $availability->is_available
                            && $availability->start_time
                            && $availability->end_time
                            && ($shift->start_time < $availability->start_time || $shift->end_time > $availability->end_time);

                        if ($unavailableDay || $outsideWindow) {
                            $sidebarConflictCount++;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Likayan ang crash kung wala pa ready ang DB o table
            }

            $view->with(compact('pendingShiftCount', 'sidebarConflictCount'));
        });
    }
}