<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'username'          => 'Admin',
                'password'          => 'admin1234',
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            GolonganSeeder::class,
            JabatanSeeder::class,
            UnitKerjaSeeder::class,
            PegawaiSeeder::class,
            UserSeeder::class,
        ]);
    }
}