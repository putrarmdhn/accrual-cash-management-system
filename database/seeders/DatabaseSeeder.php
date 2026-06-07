<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    // Hapus user admin & owner jika sudah ada
    User::where('email', 'admin@email.com')->delete();
    User::where('email', 'owner@email.com')->delete();

    User::create([
        'name' => 'Admin',
        'email' => 'admin@email.com',
        'password' => Hash::make('12345678'),
        'role' => 'admin'
    ]);

    User::create([
        'name' => 'Owner',
        'email' => 'owner@email.com',
        'password' => Hash::make('12345678'),
        'role' => 'owner'
    ]);
}
}