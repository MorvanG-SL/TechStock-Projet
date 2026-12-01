<?php
require_once __DIR__ . '/AccesDB.php';

class Users extends AccesDB {
    public function findByUsername(string $username): ?array {
        $pdo = self::getConnexion();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}