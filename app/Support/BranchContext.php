<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class BranchContext
{
    public const BRANCHES = [
        'JB Lapu Lapu' => ['code' => 'LL', 'location' => 'Lapu-Lapu City, Cebu'],
        'JB Centro'    => ['code' => 'CT', 'location' => 'Mandaue / Centro, Cebu'],
        'JB Briones'   => ['code' => 'BR', 'location' => 'Cebu City, Cebu'],
    ];

    public static function activeBranch(?User $user = null): string
    {
        $user = $user ?? Auth::user();
        $validBranches = array_keys(self::BRANCHES);

        $userBranch = ($user && in_array($user->branch ?? '', $validBranches, true))
            ? $user->branch
            : 'JB Lapu Lapu';

        if (!$user || $user->role !== 'admin') {
            return $userBranch;
        }

        $sessionBranch = session('active_branch', $userBranch);

        return in_array($sessionBranch, $validBranches, true)
            ? $sessionBranch
            : 'JB Lapu Lapu';
    }

    public static function scopeUsers(Builder $query, ?string $branch = null): Builder
    {
        $branch = $branch ?? self::activeBranch();

        if (!Schema::hasColumn('users', 'branch')) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($branch) {
            $q->where('branch', $branch);
            if ($branch === 'JB Lapu Lapu') {
                $q->orWhereNull('branch')->orWhere('branch', '');
            }
        });
    }

    public static function scopeShifts(Builder $query, ?string $branch = null): Builder
    {
        $branch = $branch ?? self::activeBranch();

        if (Schema::hasColumn('shifts', 'branch')) {
            return $query->where(function (Builder $q) use ($branch) {
                $q->where('branch', $branch);
                if ($branch === 'JB Lapu Lapu') {
                    $q->orWhereNull('branch')->orWhere('branch', '');
                }
            });
        }

        return $query->whereHas('user', function (Builder $userQuery) use ($branch) {
            self::scopeUsers($userQuery, $branch);
        });
    }

    public static function scopeShiftRequests(Builder $query, ?string $branch = null): Builder
    {
        $branch = $branch ?? self::activeBranch();

        if (Schema::hasColumn('shift_requests', 'branch')) {
            return $query->where(function (Builder $q) use ($branch) {
                $q->where('branch', $branch);
                if ($branch === 'JB Lapu Lapu') {
                    $q->orWhereNull('branch')->orWhere('branch', '');
                }
            });
        }

        return $query->whereHas('user', function (Builder $userQuery) use ($branch) {
            self::scopeUsers($userQuery, $branch);
        });
    }
}