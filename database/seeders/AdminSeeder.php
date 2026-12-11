<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')
            ->where('email', 'wan12345')
            ->update([
                'email' => 'wan12345@gmail.com',
                'password' => Hash::make('12345wan'),
                'updated_at' => now(),
            ]);
    }
}