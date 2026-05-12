<?php
function getDB(): PDO {
    static $db = null;
    if ($db) return $db;

    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $db = new PDO('sqlite:' . $dir . '/collage.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA journal_mode=WAL');

    $db->exec('
        CREATE TABLE IF NOT EXISTS settings (
            key   TEXT PRIMARY KEY,
            value TEXT NOT NULL DEFAULT ""
        );
        CREATE TABLE IF NOT EXISTS titles (
            id    INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL UNIQUE
        );
        CREATE TABLE IF NOT EXISTS captions (
            id      INTEGER PRIMARY KEY AUTOINCREMENT,
            caption TEXT NOT NULL UNIQUE
        );
        CREATE TABLE IF NOT EXISTS generations (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            filename     TEXT NOT NULL,
            template     INTEGER DEFAULT 1,
            angle        TEXT DEFAULT "front",
            title        TEXT,
            name         TEXT,
            subtitle     TEXT,
            before_label TEXT,
            after_label  TEXT,
            created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ');

    // Seed default data on first run
    if ((int)$db->query('SELECT COUNT(*) FROM titles')->fetchColumn() === 0) {
        $db->exec("INSERT INTO titles (title) VALUES
            ('Lips Filler'),('Botox'),('Cheek Filler'),('Nose Filler'),('Jaw Filler'),('Under Eye Filler')");
    }
    if ((int)$db->query('SELECT COUNT(*) FROM captions')->fetchColumn() === 0) {
        $db->exec("INSERT INTO captions (caption) VALUES
            ('Side profile... lip flip'),('Natural results'),('Immediate swelling'),
            ('1 week post treatment'),('Before and after 1ml'),('Same day results')");
    }
    if ((int)$db->query("SELECT COUNT(*) FROM settings WHERE key='doctor_name'")->fetchColumn() === 0) {
        $db->exec("INSERT INTO settings (key,value) VALUES ('doctor_name','')");
    }

    return $db;
}

function getSetting(string $key, string $default = ''): string {
    try {
        $s = getDB()->prepare('SELECT value FROM settings WHERE key=?');
        $s->execute([$key]);
        $r = $s->fetchColumn();
        return $r !== false ? $r : $default;
    } catch (Exception $e) { return $default; }
}

function setSetting(string $key, string $value): void {
    getDB()->prepare('INSERT OR REPLACE INTO settings (key,value) VALUES (?,?)')->execute([$key, $value]);
}

function getTitles(): array {
    return getDB()->query('SELECT id, title FROM titles ORDER BY title ASC')->fetchAll();
}

function getCaptions(): array {
    return getDB()->query('SELECT id, caption FROM captions ORDER BY caption ASC')->fetchAll();
}

function getGenerations(): array {
    return getDB()->query('SELECT * FROM generations ORDER BY created_at DESC')->fetchAll();
}
