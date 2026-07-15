<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\tbl_user;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\tbl_user>
 */
class tbl_userFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'contact_no' => $this->faker->phoneNumber,
            'state' => $this->faker->state,
            'city' => $this->faker->city,
            'area' => $this->faker->streetName,
            'pincode' => $this->faker->postcode,
            'password' => bcrypt('password'), // Default password
            'current_login' => str(),
            'last_login' => now()->subDays(rand(1, 30)),
            'role_nm' => 'Super-Admin', // Example: 1=User, 2=Super Admin, etc.
            'role_id' => rand(1, 3), // Example: 1=User, 2=Super Admin, etc.
            'active_sts' => 1,
            'delete_sts' => 0,
            'created_at' => now(),
        ];
    }
    
}
