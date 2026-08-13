<?php
require_once 'config.php';
vereisLogin();

$id           = (int)($_GET['id'] ?? 0);
$gebruiker_id = $_SESSION['gebruiker_id'];

$stmt = db()->prepare("SELECT website FROM wachtwoorden WHERE id = ? AND gebruiker_id = ?");
$stmt->execute([$id, $gebruiker_id]);
$pw = $stmt->fetch();

if ($pw) {
    db()->prepare("DELETE FROM wachtwoorden WHERE id = ? AND gebruiker_id = ?")
       ->execute([$id, $gebruiker_id]);
    $_SESSION['success'] = "🗑️ Wachtwoord voor \"{$pw['website']}\" verwijderd.";
}

header('Location: dashboard.php');
exit;
