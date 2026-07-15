<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\tbl_user; // Import the model

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create 50 dummy users using factory
        tbl_user::factory()->count(1)->create();
    }
}
