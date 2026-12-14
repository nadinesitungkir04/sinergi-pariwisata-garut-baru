<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(WisataSeeder::class);
        $this->call(TiketSeeder::class);
        $this->call(PenginapanSeeder::class);
        $this->call(TourGuideSeeder::class);
        $this->call(AgenWisataSeeder::class);

        /**User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);**/
    }
}
