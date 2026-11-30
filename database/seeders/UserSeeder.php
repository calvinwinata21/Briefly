<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@himpunan.or.id'],
            [
                'name' => 'Head of Media Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'designer@himpunan.or.id'],
            [
                'name' => 'Lead Designer Specialist',
                'password' => Hash::make('password123'),
                'role' => 'designer',
            ]
        );

        $legacyRequester = User::where('email', 'panitia@himpunan.or.id')->first();
        if ($legacyRequester && ! User::where('email', 'acara@himpunan.or.id')->exists()) {
            $legacyRequester->update([
                'email' => 'acara@himpunan.or.id',
                'name' => 'Divisi Acara',
                'role' => 'requester',
                'division' => 'Acara',
            ]);
        }

        foreach (User::REQUESTER_DIVISIONS as $division) {
            $slug = strtolower($division);
            User::updateOrCreate(
                ['email' => "{$slug}@himpunan.or.id"],
                [
                    'name' => "Divisi {$division}",
                    'password' => Hash::make('password123'),
                    'role' => 'requester',
                    'division' => $division,
                ]
            );
        }
    }
}
