<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path to your guest.txt file
        $file = base_path('app/guest.txt');

        if (!file_exists($file)) {
            $this->command->error("File guest.txt not found in /app folder!");
            return;
        }

        // Read each line from guest.txt (skip empty lines)
        $names = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($names as $name) {
            Guest::create([
                'name' => trim($name),
            ]);
        }

        $this->command->info(count($names) . " guests imported from guest.txt!");
    }
}
