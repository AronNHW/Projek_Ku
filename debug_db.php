<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=Game_Projek', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in Game_Projek:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

    if (in_array('games', $tables)) {
        $count = $pdo->query("SELECT count(*) FROM games")->fetchColumn();
        echo "Games count: $count\n";
    } else {
        echo "TABLE 'games' NOT FOUND!\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
