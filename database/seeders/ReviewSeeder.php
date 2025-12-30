<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Rating;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $game = Game::where('surname', 'youtube-premium')->first();

        if ($game) {
            // Clear existing ratings for this game to avoid duplicates if re-run
            Rating::where('game_id', $game->id)->delete();

            $reviews = [
                [
                    'reviewer_name' => 'Sarah J.',
                    'rating' => 100, // 5 stars
                    'review' => 'Absolutely worth it! No ads makes such a difference.',
                    'created_at' => now()->subDays(2),
                ],
                [
                    'reviewer_name' => 'Mike tyson',
                    'rating' => 80, // 4 stars
                    'review' => 'Great for offline downloads, but a bit pricey compared to others.',
                    'created_at' => now()->subDays(5),
                ],
                [
                    'reviewer_name' => 'Alex Gamer',
                    'rating' => 100, // 5 stars
                    'review' => 'Best subscription I have. Background play on mobile is a lifesaver.',
                    'created_at' => now()->subWeek(),
                ],
                [
                    'reviewer_name' => 'John Doe',
                    'rating' => 20, // 1 star
                    'review' => 'Too expensive for what it offers. I prefer other services.',
                    'created_at' => now()->subWeeks(2),
                ]
            ];

            foreach ($reviews as $rev) {
                Rating::create([
                    'game_id' => $game->id,
                    'rating' => $rev['rating'],
                    'session_id' => 'dummy_session_' . uniqid(),
                    'reviewer_name' => $rev['reviewer_name'],
                    'review' => $rev['review'],
                    'created_at' => $rev['created_at'],
                    'updated_at' => $rev['created_at'],
                ]);
            }

            // Recalculate average
            $avg = Rating::where('game_id', $game->id)->avg('rating');
            $game->rating = $avg;
            $game->save();

            $this->command->info('Dummy reviews added for YouTube Premium.');
        } else {
            $this->command->error('YouTube Premium product not found. Please run VariantProductSeeder first.');
        }
    }
}
