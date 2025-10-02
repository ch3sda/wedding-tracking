<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;
use Faker\Factory as Faker;

class GuestSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 150; $i++) {
            $moneyUSD = $faker->randomFloat(2, 0, 200); // USD between 0-200
            $moneyKHR = $faker->numberBetween(0, 800000); // KHR between 0-800k

            // Attended if any money is entered or randomly true/false
            $attended = $moneyUSD > 0 || $moneyKHR > 0 ? true : $faker->boolean(50);

            Guest::create([
                'name' => $faker->name,
                'money_usd' => $moneyUSD,
                'money_khr' => $moneyKHR,
                'attended' => $attended,
                'note' => $faker->optional()->sentence(6)
            ]);
        }
    }
}
