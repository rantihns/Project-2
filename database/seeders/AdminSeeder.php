<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@majaagung.co.id'],
            [
                'name' => 'Administrator BlackSpider',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}