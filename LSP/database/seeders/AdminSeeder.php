<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        $admin = User::firstOrNew([
            'email' => 'admin@seminar.com',
        ]);

        if (!$admin->exists) {
            $admin->name = 'Administrator';
            $admin->password = 'Admin123!';
            $admin->role = 'admin';
            $admin->status = 'approved';

            $admin->save();
        }
    }
}