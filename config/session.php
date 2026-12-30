<?php
/**
 * Tdcoroots - Database-backed session handler
 *
 * Used on serverless platforms (Vercel) where the filesystem is not
 * shared between function invocations. Sessions live in TiDB/MySQL.
 */

require_once __DIR__ . '/database.php';

function db_session_table(PDO $db): void {
    $db->exec("CREATE TABLE IF NOT EXISTS php_sessions (
        id VARCHAR(128) NOT NULL PRIMARY KEY,
        data MEDIUMBLOB,
        touched INT UNSIGNED NOT NULL
    ) ENGINE=InnoDB");
}

session_set_save_handler(
    function (): bool {
        db_session_table(getDB());
        return true;
    },
    function (): bool {
        return true;
    },
    function (string $id): string|false {
        $stmt = getDB()->prepare('SELECT data FROM php_sessions WHERE id = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : (string)$data;
    },
    function (string $id, string $data): bool {
        $stmt = getDB()->prepare('REPLACE INTO php_sessions (id, data, touched) VALUES (?, ?, ?)');
        return $stmt->execute([$id, $data, time()]);
    },
    function (string $id): bool {
        $stmt = getDB()->prepare('DELETE FROM php_sessions WHERE id = ?');
        return $stmt->execute([$id]);
    },
    function (int $max_lifetime): int|false {
        $stmt = getDB()->prepare('DELETE FROM php_sessions WHERE touched < ?');
        $stmt->execute([time() - $max_lifetime]);
        return $stmt->rowCount();
    }
);
