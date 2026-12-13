<?php
// Uses PostgreSQL on Render and SQLite on your computer
function db() {
    $url = getenv('DATABASE_URL');
    if ($url) {
        $p = parse_url($url);
        $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s',
            $p['host'], $p['port'] ?? 5432, ltrim($p['path'], '/'));
        $pdo = new PDO($dsn, rawurldecode($p['user']), rawurldecode($p['pass']));
        $id = 'SERIAL PRIMARY KEY';
    } else {
        $pdo = new PDO('sqlite:/var/www/data/registrations.sqlite');
        $id = 'INTEGER PRIMARY KEY AUTOINCREMENT';
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS registrations (
        id $id, name TEXT, email TEXT, phone TEXT, dob TEXT,
        gender TEXT, course TEXT, address TEXT, created_at TEXT
    )");
    return $pdo;
}