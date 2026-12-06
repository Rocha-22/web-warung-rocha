<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Rizky Rocha',
            'username' => 'admin',
            'email' => 'admin@warungrocha.id',
            'password' => Hash::make('AdminWarung123'),
            'role' => 'admin',
        ]);

        $this->call([
            ProdukSeeder::class,
        ]);
    }
}