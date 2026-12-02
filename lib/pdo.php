<?php
/**
 * Connexion à la base de données.
 *
 * Les identifiants ne sont jamais écrits dans ce fichier. Ordre de priorité :
 *   1. lib/config.local.php (non versionné, à créer sur le serveur à partir de config.local.example.php)
 *   2. Variables d'environnement DB_HOST, DB_NAME, DB_USER, DB_PASS
 *   3. Valeurs par défaut du docker-compose (développement local)
 */

$config = [];
if (file_exists(__DIR__ . '/config.local.php')) {
    $config = require __DIR__ . '/config.local.php';
}

$host = $config['host'] ?? getenv('DB_HOST') ?: 'db';
$db   = $config['name'] ?? getenv('DB_NAME') ?: 'studi_checkit';
$user = $config['user'] ?? getenv('DB_USER') ?: 'studi';
$pass = $config['pass'] ?? getenv('DB_PASS') ?: 'studi';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_TIMEOUT => 5
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Ne pas afficher le détail de l'erreur (hôte, utilisateur) aux visiteurs
    error_log('Erreur de connexion à la base de données : ' . $e->getMessage());
    http_response_code(500);
    if (!empty($config['debug'])) {
        // 'debug' => true dans config.local.php : afficher le détail (à retirer ensuite)
        die('Erreur BDD : ' . htmlspecialchars($e->getMessage()) .
            '<br>Configuration : ' . htmlspecialchars("$host / $db / $user"));
    }
    die('Le service est momentanément indisponible. Merci de réessayer plus tard.');
}
