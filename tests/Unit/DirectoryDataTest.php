<?php

namespace Tests\Unit;

use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoTeamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DirectoryDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_team_seeder_creates_linked_directory_and_notice_data_idempotently(): void
    {
        $this->seed(DemoTeamSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'miriam.hr@teamboard.local',
            'job_title' => 'People Coordinator',
        ]);
        $this->assertDatabaseHas('departments', ['code' => 'IT']);

        $announcement = Announcement::query()
            ->where('title', 'IT Helpdesk Contact and Support Hours')
            ->firstOrFail();

        $this->assertSame('Samuel Foka', $announcement->author->name);
        $this->assertSame('IT', $announcement->department->code);

        $this->seed(DemoTeamSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'samuel.it@teamboard.local')->count());
        $this->assertSame(1, Announcement::query()->where('title', 'IT Helpdesk Contact and Support Hours')->count());
    }

    public function test_default_database_seeder_includes_the_demo_team(): void
    {
        Storage::fake('local');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'miriam.hr@teamboard.local']);
        $this->assertDatabaseHas('announcements', ['title' => 'IT Helpdesk Contact and Support Hours']);
    }
}
