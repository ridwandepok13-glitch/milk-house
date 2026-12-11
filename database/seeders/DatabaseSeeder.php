<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Admin',
                'email' => 'wan12345',
                'password' => Hash::make('12345wan'),
            ]
        );
    }
}