<?php

use App\Models\Game;
use App\Models\Variant;

$game = Game::updateOrCreate(
    ['surname' => 'youtube-premium'],
    [
        'name' => 'YouTube Premium',
        'price' => 15.00,
        'stock' => 999,
        'desc' => '<p>Nikmati YouTube tanpa iklan, unduh video untuk ditonton secara offline, dan putar video di latar belakang sambil menggunakan aplikasi lain atau saat layar terkunci.</p><p><strong>Fitur Utama:</strong></p><ul><li>Bebas iklan di semua platform YouTube.</li><li>YouTube Music Premium disertakan.</li><li>Pemutaran latar belakang.</li><li>Akses ke YouTube Originals.</li></ul>',
        'genre' => 'Subscription, Service',
        'platforms' => 'Android, iOS, PC, TV',
        'developers' => 'Google LLC',
        'publishers' => 'YouTube',
        'release' => 'Nov 14, 2014',
        'cover' => 'https://upload.wikimedia.org/wikipedia/commons/d/dd/YouTube_Premium_logo.svg',
        'footage' => [
            'https://res.cloudinary.com/gianlucajahn/image/upload/v1658188604/cyberpunk_n6jitl.jpg',
            'https://res.cloudinary.com/gianlucajahn/image/upload/c_scale,q_100,w_1920/v1658235373/cyberpunk_1_s00vwf.jpg'
        ]
    ]
);

// Add Variants
$game->variants()->delete();
$variants = [
    ['name' => '1 Bulan Individual', 'price' => 59000],
    ['name' => '1 Tahun Individual', 'price' => 590000],
    ['name' => '1 Bulan Keluarga (5 Anggota)', 'price' => 99000],
    ['name' => '1 Bulan Pelajar', 'price' => 35000],
];

foreach ($variants as $v) {
    $game->variants()->create($v);
}

echo "YouTube Premium dummy data created successfully with " . count($variants) . " variants!";
