<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Extension;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TelephonyDirectorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departmentsData = [
            ['name' => 'ICT Division', 'code' => 'ICT', 'block' => '2B4'],
            ['name' => 'Finance & Accounts', 'code' => 'FIN&ACC', 'block' => '1A3'],
            ['name' => 'Academic Registry', 'code' => 'REG', 'block' => '1A5'],
            ['name' => 'Human Resource', 'code' => 'HR&ADM', 'block' => '2C2'],
            ['name' => 'Procurement & Supply Chain', 'code' => 'SCM', 'block' => '2B3'],
            ['name' => 'Security & Operations', 'code' => 'SEC', 'block' => 'Main Gate'],
        ];
        $departments = [];
        foreach ($departmentsData as $dept) {
            $departments[$dept['code']] = Department::updateOrCreate(
                ['code' => $dept['code']],
                [
                    'name' => $dept['name'],
                    'block' => $dept['block'],
                    'is_active' => true,
                ]
            );
        }
        // Extensions + assigned staff
        $directory = [
            [
                'department_code' => 'ICT',
                'extension_number' => '123',
                'line_label' => 'ICT Helpdesk',
                'location' => 'Room 2B5, 2nd Floor',
                'users' => [
                    [
                        'name' => 'Khamis Bahati',
                        'staff_number' => 'BMA-ICT-001',
                        'job_title' => 'ICT Officer',
                        'email' => 'kbahati@bma.ac.ke',
                        'role' => 'ict_admin',
                        'is_primary' => true,
                    ],
                    [
                        'name' => 'Mark Faraji',
                        'staff_number' => 'BMA-ICT-002',
                        'job_title' => 'Network Administrator',
                        'email' => 'm.faraji@bma.ac.ke',
                        'role' => 'ict_admin',
                        'is_primary' => false,
                    ],
                ],
            ],
            [
                'department_code' => 'ICT',
                'extension_number' => '129',
                'line_label' => 'Head of ICT',
                'location' => 'Room 2A2, Second Floor',
                'users' => [
                    [
                        'name' => 'Felix Muriuki',
                        'staff_number' => 'BMA-ICT-003',
                        'job_title' => 'Principal ICT Officer',
                        'email' => 'f.muriuki@bma.ac.ke',
                        'role' => 'ict_admin',
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'department_code' => 'FIN&ACC',
                'extension_number' => '111',
                'line_label' => 'Student Finance Desk',
                'location' => 'Room 1A3, 1st Floor',
                'users' => [
                    [
                        'name' => 'Ruth Ngombo',
                        'staff_number' => 'BMA-FIN-001',
                        'job_title' => 'Accountant',
                        'email' => 'r.ngombo@bma.ac.ke',
                        'role' => 'staff',
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'department_code' => 'REG',
                'extension_number' => '3001',
                'line_label' => 'Admissions Office',
                'location' => 'Room 1A5, Ground Floor',
                'users' => [
                    [
                        'name' => 'Peter Otieno',
                        'staff_number' => 'BMA-REG-001',
                        'job_title' => 'Senior Administrative Assistant',
                        'email' => 'potieno@bma.ac.ke',
                        'role' => 'staff',
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'department_code' => 'HR&ADM',
                'extension_number' => '4001',
                'line_label' => 'HR Reception',
                'location' => 'Room 210, 1st Floor',
                'users' => [
                    [
                        'name' => 'Fatma Salim',
                        'staff_number' => 'BMA-HR-001',
                        'job_title' => 'Human Resource Officer',
                        'email' => 'fsalim@bma.ac.ke',
                        'role' => 'staff',
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'department_code' => 'SEC',
                'extension_number' => '9001',
                'line_label' => 'Main Gate Control Room',
                'location' => 'Main Gate',
                'users' => [], // Shared line with no individual staff assigned
            ],
        ];

        foreach ($directory as $item) {
            $department = $departments[$item['department_code']];

            $extension = Extension::updateOrCreate(
                ['extension_number' => $item['extension_number']],
                [
                    'department_id' => $department->id,
                    'line_label' => $item['line_label'],
                    'location' => $item['location'],
                    'is_active' => true,
                ]
            );

            foreach ($item['users'] as $userData) {
                $user = User::updateOrCreate(
                    ['email' => $userData['email']],
                    [
                        'department_id' => $department->id,
                        'name' => $userData['name'],
                        'staff_number' => $userData['staff_number'],
                        'job_title' => $userData['job_title'],
                        'password' => Hash::make('Password@123'),
                        'role' => $userData['role'],
                        'is_active' => true,
                    ]
                );

                $extension->users()->syncWithoutDetaching([
                    $user->id => ['is_primary' => $userData['is_primary']],
                ]);
            }
        }
    }
}
