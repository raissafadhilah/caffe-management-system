<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UpdateAdminPasswordSeeder extends Seeder
{
    public function run(): void
    {
        User::where('email', 'admin@gmail.com')->update([
            'password' => Hash::make('admin123')
        ]);
    }
}
