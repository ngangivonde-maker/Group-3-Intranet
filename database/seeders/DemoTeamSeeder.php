<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoTeamSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'HR' => Department::query()->firstOrCreate(
                ['code' => 'HR'],
                ['name' => 'Human Resources', 'description' => 'People operations and staff support.'],
            ),
            'IT' => Department::query()->firstOrCreate(
                ['code' => 'IT'],
                ['name' => 'Information Technology', 'description' => 'Technology and intranet support.'],
            ),
            'OPS' => Department::query()->firstOrCreate(
                ['code' => 'OPS'],
                ['name' => 'Operations', 'description' => 'Facilities and daily operations.'],
            ),
        ];

        $teamMembers = [
            ['name' => 'Miriam Tanyi', 'email' => 'miriam.hr@teamboard.local', 'role' => 'employee', 'department' => 'HR', 'job_title' => 'People Coordinator'],
            ['name' => 'Samuel Foka', 'email' => 'samuel.it@teamboard.local', 'role' => 'employee', 'department' => 'IT', 'job_title' => 'Support Analyst'],
            ['name' => 'Aline Neba', 'email' => 'aline.ops@teamboard.local', 'role' => 'manager', 'department' => 'OPS', 'job_title' => 'Operations Manager'],
        ];

        foreach ($teamMembers as $teamMember) {
            User::query()->firstOrCreate(
                ['email' => $teamMember['email']],
                [
                    'name' => $teamMember['name'],
                    'password' => Hash::make('Password123!'),
                    'role' => $teamMember['role'],
                    'department_id' => $departments[$teamMember['department']]->id,
                    'job_title' => $teamMember['job_title'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }

        $itSupport = User::query()->where('email', 'samuel.it@teamboard.local')->firstOrFail();

        Announcement::query()->firstOrCreate(
            ['title' => 'IT Helpdesk Contact and Support Hours'],
            [
                'user_id' => $itSupport->id,
                'department_id' => $departments['IT']->id,
                'category' => 'it',
                'body' => 'Contact the IT team during office hours for account, device, and intranet support.',
                'is_pinned' => false,
                'published_at' => now(),
            ],
        );
    }
}
