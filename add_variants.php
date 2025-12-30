<?php

use App\Models\Game;
use App\Models\Variant;

$game = Game::where('name', 'YouTube Premium')->first();

if ($game) {
    // Clear existing variants just in case
    $game->variants()->delete();

    // Add variants
    $variants = [
        ['name' => '1 Month Subscription', 'price' => 59.00],
        ['name' => '2 Months Subscription', 'price' => 110.00],
        ['name' => '3 Months Subscription', 'price' => 150.00],
    ];

    foreach ($variants as $v) {
        $game->variants()->create($v);
    }

    echo "Variants added for YouTube Premium successfully!\n";
} else {
    echo "YouTube Premium product not found.\n";
}
