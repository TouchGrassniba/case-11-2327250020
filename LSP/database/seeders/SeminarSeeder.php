<?php

namespace Database\Seeders;

use App\Models\Seminar;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        Seminar::firstOrCreate(
            ['title' => 'Artificial Intelligence Seminar'],
            [
                'description' => 'Seminar mengenai perkembangan dan penerapan Artificial Intelligence.',
                'kategori' => 'Teknologi',
                'speaker' => 'Pembicara AI',
                'event_date' => now()->addDays(30),
                'registration_deadline' => now()->addDays(25),
                'location' => 'Aula Universitas',
                'price' => 50000,
                'quota' => 100,
                'status' => 'open',
            ]
        );

        Seminar::firstOrCreate(
            ['title' => 'Web Development Seminar'],
            [
                'description' => 'Seminar mengenai pengembangan website menggunakan teknologi modern.',
                'kategori' => 'Teknologi',
                'speaker' => 'Pembicara Web Development',
                'event_date' => now()->addDays(40),
                'registration_deadline' => now()->addDays(35),
                'location' => 'Aula Universitas',
                'price' => 75000,
                'quota' => 150,
                'status' => 'open',
            ]
        );

        Seminar::firstOrCreate(
            ['title' => 'Cyber Security Seminar'],
            [
                'description' => 'Seminar mengenai keamanan informasi dan pencegahan serangan siber.',
                'kategori' => 'Teknologi',
                'speaker' => 'Pembicara Cyber Security',
                'event_date' => now()->addDays(50),
                'registration_deadline' => now()->addDays(45),
                'location' => 'Aula Universitas',
                'price' => 100000,
                'quota' => 200,
                'status' => 'open',
            ]
        );
    }
}