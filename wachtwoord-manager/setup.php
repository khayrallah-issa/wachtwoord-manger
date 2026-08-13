<?php
/**
 * Setup — Eenmalig uitvoeren om de database en tabellen aan te maken.
 * Bezoek: http://localhost/wachtwoord-manager/setup.php
 * Verwijder dit bestand daarna!
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wachtwoord_manager');

try {
    // Verbinding zonder database naam (want die bestaat nog niet)
  $pdo = new PDO('mysql:host='.DB_HOST.';port=3306;charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Database aanmaken
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    // Gebruikers tabel
    $pdo->exec("CREATE TABLE IF NOT EXISTS gebruikers (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        gebruikersnaam VARCHAR(100) NOT NULL UNIQUE,
        wachtwoord_hash VARCHAR(255) NOT NULL,
        aangemaakt DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Wachtwoorden tabel
    $pdo->exec("CREATE TABLE IF NOT EXISTS wachtwoorden (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        gebruiker_id INT NOT NULL,
        website     VARCHAR(255) NOT NULL,
        gebruikersnaam VARCHAR(255) NOT NULL,
        wachtwoord  TEXT NOT NULL,
        notitie     TEXT,
        aangemaakt  DATETIME DEFAULT CURRENT_TIMESTAMP,
        bijgewerkt  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (gebruiker_id) REFERENCES gebruikers(id) ON DELETE CASCADE
    )");

    // Standaard account aanmaken (gebruikersnaam: admin, wachtwoord: Admin123!)
    $hash = password_hash('Admin123!', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO gebruikers (gebruikersnaam, wachtwoord_hash) VALUES (?, ?)");
    $stmt->execute(['admin', $hash]);

    echo '<div style="font-family:sans-serif;max-width:500px;margin:60px auto;padding:30px;border:1px solid #4CAF50;border-radius:8px;background:#f0fff0;">';
    echo '<h2 style="color:#2e7d32">✅ Setup geslaagd!</h2>';
    echo '<p>Database en tabellen zijn aangemaakt.</p>';
    echo '<p><strong>Inloggegevens:</strong><br>';
    echo 'Gebruikersnaam: <code>admin</code><br>';
    echo 'Wachtwoord: <code>Admin123!</code></p>';
    echo '<p style="color:#c62828">⚠️ Verander je wachtwoord na inloggen en verwijder setup.php!</p>';
    echo '<a href="index.php" style="display:inline-block;padding:10px 20px;background:#2e7d32;color:white;text-decoration:none;border-radius:6px">Naar login →</a>';
    echo '</div>';

} catch (PDOException $e) {
    echo '<div style="font-family:sans-serif;padding:30px;color:#c62828;">';
    echo '<h2>❌ Setup mislukt</h2>';
    echo '<p>Fout: ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Controleer of XAMPP draait en MySQL aan staat.</p>';
    echo '</div>';
}
