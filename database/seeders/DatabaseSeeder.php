<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\NewsSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            OrganizationSeeder::class,
            DivisionMemberSeeder::class,
            NewsSeeder::class,
            PublicationSeeder::class,
            ModuleSeeder::class,
            AdminUserSeeder::class,
        ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // // 👉 Tambahin ini
        // $this->call([
        //     NewsSeeder::class,
        // ]);
    }
    
}
