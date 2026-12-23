<?php
declare(strict_types=1);

/** Creates the tables and the starting content the first time the site runs. */
function install(PDO $db): void
{
    try {
        $db->query('SELECT 1 FROM settings LIMIT 1');
        return;
    } catch (PDOException) {
        // First run.
    }
    $sqlite = is_sqlite($db);
    $id = $sqlite ? 'id INTEGER PRIMARY KEY AUTOINCREMENT' : 'id INT AUTO_INCREMENT PRIMARY KEY';
    $end = $sqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $page = "slug VARCHAR(160) NOT NULL UNIQUE, image VARCHAR(255), gallery TEXT, featured INT NOT NULL DEFAULT 0, published INT NOT NULL DEFAULT 1, sort INT NOT NULL DEFAULT 0";
    $tables = [
        "admins ($id, name VARCHAR(120), email VARCHAR(190) NOT NULL UNIQUE, pass VARCHAR(255) NOT NULL, created_at VARCHAR(19))",
        "hits ($id, k VARCHAR(120) NOT NULL, at INT NOT NULL)",
        "destinations ($id, $page, name VARCHAR(120) NOT NULL, name_ml VARCHAR(120), category VARCHAR(20), tagline VARCHAR(255), description TEXT, attractions TEXT, highlights TEXT, best_time VARCHAR(120), lat VARCHAR(12), lng VARCHAR(12))",
        "packages ($id, $page, type VARCHAR(12) NOT NULL, title VARCHAR(190) NOT NULL, theme VARCHAR(60), nights INT NOT NULL DEFAULT 0, days INT NOT NULL DEFAULT 0, price INT, price_note VARCHAR(120), summary TEXT, highlights TEXT, itinerary TEXT, inclusions TEXT, exclusions TEXT, places VARCHAR(255), group_size VARCHAR(80), schedule VARCHAR(190))",
        "vehicles ($id, $page, name VARCHAR(120) NOT NULL, examples VARCHAR(190), seats INT NOT NULL DEFAULT 4, bags INT NOT NULL DEFAULT 2, best_for VARCHAR(190), features TEXT, rate_km INT)",
        "testimonials ($id, name VARCHAR(120) NOT NULL, place VARCHAR(120), body TEXT, rating INT NOT NULL DEFAULT 5, published INT NOT NULL DEFAULT 1, sort INT NOT NULL DEFAULT 0)",
        "bookings ($id, ref VARCHAR(16) NOT NULL UNIQUE, kind VARCHAR(12) NOT NULL, status VARCHAR(12) NOT NULL DEFAULT 'new', name VARCHAR(120) NOT NULL, phone VARCHAR(40), phone_digits VARCHAR(20), email VARCHAR(190), subject VARCHAR(255), travel_date VARCHAR(10), guests INT, details TEXT, created_at VARCHAR(19), updated_at VARCHAR(19))",
        "notes ($id, booking_id INT NOT NULL, author VARCHAR(120), body TEXT, created_at VARCHAR(19))",
        // Created last: its presence is what marks the install as finished.
        "settings (k VARCHAR(60) NOT NULL PRIMARY KEY, v TEXT)",
    ];
    foreach ($tables as $t) {
        $db->exec('CREATE TABLE IF NOT EXISTS ' . $t . $end);
    }
    foreach (['hits (k, at)', 'bookings (status)', 'bookings (created_at)', 'notes (booking_id)'] as $n => $on) {
        try {
            $db->exec("CREATE INDEX idx_$n ON $on");
        } catch (PDOException) {
            // Already there from an interrupted install.
        }
    }
    foreach (require __DIR__ . '/seed.php' as $table => $list) {
        $sort = 0;
        foreach ($list as $r) {
            $r += $table === 'settings' ? [] : ['sort' => $sort++];
            $st = $db->prepare("INSERT INTO $table (" . implode(',', array_keys($r)) . ') VALUES (' . implode(',', array_fill(0, count($r), '?')) . ')');
            $st->execute(array_values($r));
        }
    }
}
