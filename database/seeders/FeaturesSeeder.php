<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $features = [
            [
                'title' => 'Free Delivery',
                'description_line_1' => 'Across India with cash on delivery',
                'image' => null,
                'display_order' => 1,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Quality Products',
                'description_line_1' => 'Premium quality kids fashion and accessories',
                'image' => null,
                'display_order' => 2,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Easy Returns',
                'description_line_1' => 'Hassle-free returns within 7 days',
                'image' => null,
                'display_order' => 3,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Secure Payment',
                'description_line_1' => 'Safe and secure payment options',
                'image' => null,
                'display_order' => 4,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Check if features already exist, if not insert
        foreach ($features as $feature) {
            DB::table('tbl_features')->updateOrInsert(
                ['title' => $feature['title']],
                $feature
            );
        }
    }
}
