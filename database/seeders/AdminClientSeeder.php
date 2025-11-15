<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Client;
use Illuminate\Database\Seeder;

class AdminClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($a = 1; $a < 1000000; $a++) {
            $admin = Admin::factory()->create();
            $client = Client::factory()->create();

            $admin->clients()->attach($client);
        }
    }
}
