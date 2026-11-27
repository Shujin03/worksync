<?php

namespace App\Http\Controllers;

use App\Models\StudyLoad;
use App\Models\User;
use App\Models\UserAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AvailabilityController extends Controller
{
    public const DAYS = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday',
    ];

    // Employee View: Display current user's availability + study load + auto-suggested free hours
    public function index()
    {
        $userId = Auth::id();

        $availabilities = UserAvailability::where('user_id', $userId)
            ->get()
            ->keyBy('day_of_week');

        $studyLoads = Schema::hasTable('study_loads')
            ? StudyLoad::where('user_id', $userId)
                ->orderByRaw("FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
                ->orderBy('start_time')
                ->get()
            : collect();

        $suggestedSlots = $this->computeSuggestedAvailability($studyLoads);

        return view('availability.index', compact(
            'availabilities',
            'studyLoads',
            'suggestedSlots'
        ));
    }

    // Employee Store Study Load: Add a class/subject schedule + optional PDF/image proof
    public function storeStudyLoad(Request $request)
    {
        $request->validate([
            'subject_code'  => ['nullable', 'string', 'max:50'],
            'subject_title' => ['required', 'string', 'max:150'],
            'day_of_week'   => ['required', 'string', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time'    => ['required'],
            'end_time'      => ['required', 'after:start_time'],
            'attachment'    => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $userId = Auth::id();
        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('study-loads', 'public');
        }

        StudyLoad::create([
            'user_id'         => $userId,
            'subject_code'    => $request->subject_code,
            'subject_title'   => $request->subject_title,
            'day_of_week'     => $request->day_of_week,
            'start_time'      => $request->start_time,
            'end_time'        => $request->end_time,
            'attachment_path' => $attachmentPath,
            'approval_status' => 'Approved',
        ]);

        // Auto-sync availability to computed free time if employee hasn't locked custom hours yet
        $studyLoads = StudyLoad::where('user_id', $userId)->get();
        $suggested = $this->computeSuggestedAvailability($studyLoads);
        $day = $request->day_of_week;

        if (!empty($suggested[$day])) {
            $slot = $suggested[$day];
            $existing = UserAvailability::where('user_id', $userId)
                ->where('day_of_week', $day)
                ->first();

            $isPendingCustom = $existing && (
                Schema::hasColumn('user_availabilities', 'approval_status') &&
                $existing->approval_status === 'Pending Approval'
            );

            if (!$isPendingCustom) {
                $payload = [
                    'is_available' => $slot['available'],
                    'start_time'   => $slot['available'] ? $slot['start'] : null,
                    'end_time'     => $slot['available'] ? $slot['end'] : null,
                ];
                if (Schema::hasColumn('user_availabilities', 'approval_status')) {
                    $payload['approval_status'] = 'Approved';
                }

                UserAvailability::updateOrCreate(
                    ['user_id' => $userId, 'day_of_week' => $day],
                    $payload
                );
            }
        }

        return redirect()->back()->with('success', 'Study load saved and free availability updated automatically. You can still adjust it before saving.');
    }

    // Employee Delete Study Load
    public function destroyStudyLoad(StudyLoad $studyLoad)
    {
        abort_unless((int) $studyLoad->user_id === (int) Auth::id(), 403);

        if (!empty($studyLoad->attachment_path) && Storage::disk('public')->exists($studyLoad->attachment_path)) {
            Storage::disk('public')->delete($studyLoad->attachment_path);
        }

        $studyLoad->delete();

        return redirect()->back()->with('success', 'Study load entry removed.');
    }

    // Employee Store: Save or update weekly availability (flags custom adjustments outside study load free time)
    public function store(Request $request)
    {
        $userId = Auth::id();
        $availabilityData = $request->input('availability', []);

        $studyLoads = Schema::hasTable('study_loads')
            ? StudyLoad::where('user_id', $userId)->get()
            : collect();
        $suggested = $this->computeSuggestedAvailability($studyLoads);

        $hasPendingCustom = false;

        foreach ($availabilityData as $day => $data) {
            if (!in_array($day, self::DAYS, true)) {
                continue;
            }

            $isAvailable = isset($data['active']) && $data['active'] == '1';
            $startTime = $isAvailable ? ($data['start'] ?? '08:00') : null;
            $endTime   = $isAvailable ? ($data['end'] ?? '17:00') : null;

            $approvalStatus = 'Approved';
            $suggestedDay = $suggested[$day] ?? null;

            if ($suggestedDay && $studyLoads->where('day_of_week', $day)->isNotEmpty()) {
                $matchesSuggested = (bool) $suggestedDay['available'] === $isAvailable
                    && (!$isAvailable || (
                        substr((string) $startTime, 0, 5) === substr((string) $suggestedDay['start'], 0, 5) &&
                        substr((string) $endTime, 0, 5) === substr((string) $suggestedDay['end'], 0, 5)
                    ));

                if (!$matchesSuggested) {
                    $approvalStatus = 'Pending Approval';
                    $hasPendingCustom = true;
                }
            }

            $payload = [
                'is_available' => $isAvailable,
                'start_time'   => $startTime,
                'end_time'     => $endTime,
            ];

            if (Schema::hasColumn('user_availabilities', 'approval_status')) {
                $payload['approval_status'] = $approvalStatus;
            }

            UserAvailability::updateOrCreate(
                [
                    'user_id'     => $userId,
                    'day_of_week' => $day,
                ],
                $payload
            );
        }

        $message = $hasPendingCustom
            ? 'Weekly availability saved! Custom adjustments outside your study load free time were marked as Pending Approval for Manager/Admin review.'
            : 'Weekly availability successfully updated!';

        return redirect()->back()->with('success', $message);
    }

    // Manager/Admin View: View all employees' availabilities + study loads
    public function managerIndex()
    {
        $users = User::with('availabilities')
            ->where('role', 'employee')
            ->get();

        $studyLoadsByUser = Schema::hasTable('study_loads')
            ? StudyLoad::orderBy('day_of_week')->orderBy('start_time')->get()->groupBy('user_id')
            : collect();

        return view('manager.availability', compact('users', 'studyLoadsByUser'));
    }

    // Manager/Admin Action: Approve or Reject custom availability adjustment
    public function approveAvailability(Request $request, UserAvailability $availability)
    {
        $request->validate([
            'approval_status' => ['required', 'in:Approved,Rejected'],
        ]);

        if (Schema::hasColumn('user_availabilities', 'approval_status')) {
            $availability->update([
                'approval_status' => $request->approval_status,
            ]);
        }

        return redirect()->back()->with('success', "Availability adjustment marked as {$request->approval_status}.");
    }

    private function computeSuggestedAvailability($studyLoads): array
    {
        $result = [];
        $windowStart = Carbon::createFromTimeString('08:00:00');
        $windowEnd   = Carbon::createFromTimeString('17:00:00');

        foreach (self::DAYS as $day) {
            $dayClasses = $studyLoads->where('day_of_week', $day);

            if ($dayClasses->isEmpty()) {
                $result[$day] = [
                    'available' => true,
                    'start'     => '08:00',
                    'end'       => '17:00',
                ];
                continue;
            }

            $cursor = $windowStart->copy();
            $bestSlot = null;
            $bestMinutes = 0;

            foreach ($dayClasses->sortBy('start_time') as $class) {
                $cStart = Carbon::createFromTimeString($class->start_time);
                $cEnd   = Carbon::createFromTimeString($class->end_time);

                if ($cStart->gt($cursor)) {
                    $slotEnd = $cStart->lt($windowEnd) ? $cStart : $windowEnd;
                    $mins = $cursor->diffInMinutes($slotEnd, false);
                    if ($mins > $bestMinutes) {
                        $bestMinutes = $mins;
                        $bestSlot = [$cursor->copy(), $slotEnd->copy()];
                    }
                }

                if ($cEnd->gt($cursor)) {
                    $cursor = $cEnd->copy();
                }
            }

            if ($cursor->lt($windowEnd)) {
                $mins = $cursor->diffInMinutes($windowEnd, false);
                if ($mins > $bestMinutes) {
                    $bestMinutes = $mins;
                    $bestSlot = [$cursor->copy(), $windowEnd->copy()];
                }
            }

            if ($bestSlot && $bestMinutes >= 120) {
                $result[$day] = [
                    'available' => true,
                    'start'     => $bestSlot[0]->format('H:i'),
                    'end'       => $bestSlot[1]->format('H:i'),
                ];
            } else {
                $result[$day] = [
                    'available' => false,
                    'start'     => '08:00',
                    'end'       => '17:00',
                ];
            }
        }

        return $result;
    }
}