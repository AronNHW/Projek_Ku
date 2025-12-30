<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Game;
use App\Models\Variant;

$game = Game::updateOrCreate(['surname' => 'youtube-premium'], [
    'name' => 'YouTube Premium',
    'price' => 59.00,
    'desc' => 'YouTube Premium gives you ad-free access to YouTube content across all your devices, as well as access to YouTube Music Premium and the ability to download videos and play them in the background.',
    'link' => 'https://www.youtube.com/premium',
    'release' => '2023-01-01',
    'platforms' => 'Web, Android, iOS',
    'genre' => 'Subscription',
    'developers' => 'Google',
    'publishers' => 'YouTube',
    'rating' => 90,
    'cover' => 'https://upload.wikimedia.org/wikipedia/commons/d/d4/Youtube-premium-logo.png',
    'footage' => [
        'https://img.freepik.com/free-vector/youtube-premium-logo-button-isolated-background_191567-285.jpg',
        'https://s3.amazonaws.com/digitaltrends-uploads-prod/2018/05/youtube-premium-music.jpg'
    ]
]);

$game->variants()->delete();
$game->variants()->createMany([
    ['name' => '1 Month Subscription', 'price' => 59.00],
    ['name' => '2 Months Subscription', 'price' => 110.00],
    ['name' => '3 Months Subscription', 'price' => 150.00],
]);

echo "YouTube Premium and Variants created successfully!\n";
