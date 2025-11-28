<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PromoCode;

class PromoCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PromoCode::firstOrCreate(
            ['code' => 'WELCOME'],
            ['discount_amount' => 50000]
        );

        PromoCode::firstOrCreate(
            ['code' => 'SAVE10'],
            ['discount_amount' => 100000]
        );

        PromoCode::firstOrCreate(
            ['code' => 'BELANJA'],
            ['discount_amount' => 150000]
        );

        PromoCode::firstOrCreate(
            ['code' => 'SUPERSHOES'],
            ['discount_amount' => 200000]
        );

        PromoCode::firstOrCreate(
            ['code' => 'DISCOUNT25'],
            ['discount_amount' => 250000]
        );
    }
}
