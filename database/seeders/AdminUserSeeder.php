<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@maurun.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'User',
            'username' => 'user',
            'email' => 'user@maurun.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        Event::create([
            'name' => 'Grow Run 2026',
            'jenis' => 'full_maraton',
            'slug' => 'grow-run-2026',
            'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            'date' => '2026-02-15',
            'location' => 'Yogyakarta',
            'kota' => 'Yogyakarta',
            'poster' => 'events/Grow Run 2026.webp',
            'max_participants' => 2000,
            'registration_fee' => 200000,
            'status' => 'published',
            'created_by' => $admin->id,
        ]);

        Event::create([
            'name' => 'H Run 2026',
            'jenis' => '5k',
            'slug' => 'h-run-2026',
            'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            'date' => '2026-05-28',
            'location' => 'Yogyakarta',
            'kota' => 'Yogyakarta',
            'poster' => 'events/Hartono Fun Run.webp',
            'max_participants' => 5000,
            'registration_fee' => 100000,
            'status' => 'published',
            'created_by' => $admin->id,
        ]);

        Event::create([
            'name' => 'HRSIY PDHI Fun Run',
            'jenis' => '10k',
            'slug' => 'hrsiy-pdhi-fun-run',
            'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            'date' => '2026-07-08',
            'location' => 'Jakarta',
            'kota' => 'Jakarta',
            'poster' => 'events/RSIY PDHI.webp',
            'max_participants' => 5000,
            'registration_fee' => 500000,
            'status' => 'published',
            'created_by' => $admin->id,
        ]);

        Event::create([
            'name' => 'Sae Run',
            'jenis' => '3k',
            'slug' => 'sae-run',
            'description' => 'Benefit (Jersey, BIB number, Medal, Refreshment, Water station, Doorprize)',
            'date' => '2026-02-08',
            'location' => 'Probolinggo',
            'kota' => 'Probolinggo',
            'poster' => 'events/Sae Run.webp',
            'max_participants' => 500,
            'registration_fee' => 400000,
            'status' => 'published',
            'created_by' => $admin->id,
        ]);
    }
}
