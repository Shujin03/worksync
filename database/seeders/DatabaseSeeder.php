<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $makeUserData = function (array $base) use ($password): array {
            $data = [
                'name'     => $base['name'],
                'email'    => $base['email'],
                'password' => $password,
            ];

            if (Schema::hasColumn('users', 'email_verified_at')) {
                $data['email_verified_at'] = now();
            }
            if (Schema::hasColumn('users', 'role')) {
                $data['role'] = $base['role'];
            }
            if (Schema::hasColumn('users', 'status')) {
                $data['status'] = $base['status'] ?? 'approved';
            }
            if (Schema::hasColumn('users', 'position')) {
                $data['position'] = $base['position'] ?? 'Dining Staff';
            }
            if (Schema::hasColumn('users', 'department')) {
                $data['department'] = $base['department'] ?? 'Operations';
            }
            if (Schema::hasColumn('users', 'branch')) {
                $data['branch'] = $base['branch'];
            }

            return $data;
        };

        User::updateOrCreate(
            ['email' => 'admin@worksync.test'],
            $makeUserData([
                'name'       => 'Store Admin',
                'email'      => 'admin@worksync.test',
                'role'       => 'admin',
                'status'     => 'approved',
                'position'   => 'Store Administrator',
                'department' => 'Operations',
                'branch'     => 'JB Lapu Lapu',
            ])
        );

        $branches = [
            'JB Lapu Lapu' => [
                'prefix'  => 'lapulapu',
                'manager' => 'Marco Santos',
                'emp1'    => 'Janelle Cruz',
                'emp2'    => 'Kevin Reyes',
            ],
            'JB Centro' => [
                'prefix'  => 'centro',
                'manager' => 'Carla Mendoza',
                'emp1'    => 'Paolo Navarro',
                'emp2'    => 'Trisha Villanueva',
            ],
            'JB Briones' => [
                'prefix'  => 'briones',
                'manager' => 'Rafael Domingo',
                'emp1'    => 'Bea Morales',
                'emp2'    => 'Danilo Pascual',
            ],
        ];

        $today = Carbon::today()->toDateString();
        $weekStart = Carbon::now()->startOfWeek();

        foreach ($branches as $branchName => $cfg) {
            User::updateOrCreate(
                ['email' => "manager.{$cfg['prefix']}@worksync.test"],
                $makeUserData([
                    'name'       => $cfg['manager'],
                    'email'      => "manager.{$cfg['prefix']}@worksync.test",
                    'role'       => 'manager',
                    'status'     => 'approved',
                    'position'   => 'Branch Manager',
                    'department' => 'Operations',
                    'branch'     => $branchName,
                ])
            );

            $emp1 = User::updateOrCreate(
                ['email' => "{$cfg['prefix']}.staff1@worksync.test"],
                $makeUserData([
                    'name'       => $cfg['emp1'],
                    'email'      => "{$cfg['prefix']}.staff1@worksync.test",
                    'role'       => 'employee',
                    'status'     => 'approved',
                    'position'   => 'Dining Staff',
                    'department' => 'Operations',
                    'branch'     => $branchName,
                ])
            );

            $emp2 = User::updateOrCreate(
                ['email' => "{$cfg['prefix']}.staff2@worksync.test"],
                $makeUserData([
                    'name'       => $cfg['emp2'],
                    'email'      => "{$cfg['prefix']}.staff2@worksync.test",
                    'role'       => 'employee',
                    'status'     => 'approved',
                    'position'   => 'Kitchen Staff',
                    'department' => 'Operations',
                    'branch'     => $branchName,
                ])
            );

            foreach ([$emp1, $emp2] as $index => $emp) {
                $shiftDate = $index === 0
                    ? $today
                    : (clone $weekStart)->addDays(min(6, Carbon::now()->dayOfWeek))->toDateString();

                $startTime = $index === 0 ? '08:00:00' : '13:00:00';
                $endTime   = $index === 0 ? '16:00:00' : '21:00:00';
                $station   = $index === 0 ? 'Front Counter' : 'Kitchen Prep';

                $shiftData = [
                    'user_id'    => $emp->id,
                    'station'    => $station,
                    'date'       => $shiftDate,
                    'start_time' => $startTime,
                    'end_time'   => $endTime,
                    'status'     => 'Published',
                ];

                if (Schema::hasColumn('shifts', 'shift_type')) {
                    $shiftData['shift_type'] = 'Regular';
                }
                if (Schema::hasColumn('shifts', 'staff_category')) {
                    $shiftData['staff_category'] = $emp->position ?? 'Dining Staff';
                }
                if (Schema::hasColumn('shifts', 'branch')) {
                    $shiftData['branch'] = $branchName;
                }

                Shift::updateOrCreate(
                    [
                        'user_id' => $emp->id,
                        'date'    => $shiftDate,
                    ],
                    $shiftData
                );
            }

            if (class_exists(AttendanceRecord::class) && Schema::hasTable('attendance_records')) {
                $attData = [
                    'user_id'  => $emp1->id,
                    'date'     => $today,
                    'time_in'  => '08:02:00',
                    'time_out' => null,
                    'status'   => 'Present',
                ];

                if (Schema::hasColumn('attendance_records', 'shift_time')) {
                    $attData['shift_time'] = '8:00 AM – 4:00 PM';
                }

                AttendanceRecord::updateOrCreate(
                    [
                        'user_id' => $emp1->id,
                        'date'    => $today,
                    ],
                    $attData
                );
            }

            if (class_exists(ShiftRequest::class) && Schema::hasTable('shift_requests')) {
                $targetDate = Carbon::tomorrow()->toDateString();

                $reqData = [
                    'user_id'     => $emp2->id,
                    'target_date' => $targetDate,
                    'status'      => 'Pending Review',
                ];

                if (Schema::hasColumn('shift_requests', 'request_type')) {
                    $reqData['request_type'] = 'Shift Swap';
                }
                if (Schema::hasColumn('shift_requests', 'reason')) {
                    $reqData['reason'] = "Requesting schedule adjustment for {$branchName}.";
                }
                if (Schema::hasColumn('shift_requests', 'branch')) {
                    $reqData['branch'] = $branchName;
                }

                ShiftRequest::firstOrCreate(
                    [
                        'user_id'     => $emp2->id,
                        'target_date' => $targetDate,
                        'status'      => 'Pending Review',
                    ],
                    $reqData
                );
            }
        }
    }
}