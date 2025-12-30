<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Variant;

class VariantProductSeeder extends Seeder
{
    public function run()
    {
        // Check if exists to avoid duplicates
        $existing = Game::where('surname', 'youtube-premium')->first();
        if ($existing) {
            $existing->delete();
        }

        // Create the main product
        $game = Game::create([
            'name' => 'YouTube Premium',
            'surname' => 'youtube-premium',
            'price' => 13.99, // Base price
            'desc' => 'Enjoy YouTube ad-free, offline, and in the background. YouTube Premium gives you a better experience on the platform you love.',
            'link' => 'https://youtube.com/premium',
            'release' => '2014-11-14',
            'platforms' => 'Digital Code',
            'genre' => 'Subscription',
            'developers' => 'Google',
            'publishers' => 'Google',
            'rating' => 4.9,
            'cover' => 'https://upload.wikimedia.org/wikipedia/commons/d/dd/YouTube_Premium_logo.svg',
            'footage' => [], // Empty array for now
        ]);

        // Create Variants
        Variant::create([
            'game_id' => $game->id,
            'name' => '1 Month',
            'price' => 13.99
        ]);

        Variant::create([
            'game_id' => $game->id,
            'name' => '3 Months',
            'price' => 39.99
        ]);

        Variant::create([
            'game_id' => $game->id,
            'name' => '1 Year',
            'price' => 139.99
        ]);

        $this->command->info('YouTube Premium added with variants.');
    }
}
