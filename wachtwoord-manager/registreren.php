<?php
require_once 'config.php';

// Al ingelogd? Stuur door naar dashboard
if (!empty($_SESSION['ingelogd'])) { header('Location: dashboard.php'); exit; }

$fout    = '';
$succes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gn  = trim($_POST['gebruikersnaam'] ?? '');
    $ww  = $_POST['wachtwoord'] ?? '';
    $ww2 = $_POST['wachtwoord2'] ?? '';

    // Validatie
    if (!$gn || !$ww || !$ww2) {
        $fout = 'Vul alle velden in.';
    } elseif (strlen($gn) < 3 || strlen($gn) > 50) {
        $fout = 'Gebruikersnaam moet tussen 3 en 50 tekens zijn.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $gn)) {
        $fout = 'Gebruikersnaam mag alleen letters, cijfers, _, - en . bevatten.';
    } elseif ($ww !== $ww2) {
        $fout = 'Wachtwoorden komen niet overeen.';
    } elseif (strlen($ww) < 8) {
        $fout = 'Wachtwoord moet minimaal 8 tekens zijn.';
    } else {
        // Controleer of gebruikersnaam al bestaat
        $stmt = db()->prepare("SELECT id FROM gebruikers WHERE gebruikersnaam = ?");
        $stmt->execute([$gn]);
        if ($stmt->fetch()) {
            $fout = 'Deze gebruikersnaam is al in gebruik. Kies een andere.';
        } else {
            // Account aanmaken
            $hash = password_hash($ww, PASSWORD_BCRYPT);
            db()->prepare("INSERT INTO gebruikers (gebruikersnaam, wachtwoord_hash) VALUES (?,?)")
               ->execute([$gn, $hash]);
            $succes = 'Account aangemaakt! Je kunt nu inloggen.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registreren — Wachtwoord Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <h1>🔐 Wachtwoord Manager</h1>
    <p class="sub">Maak een nieuw account aan</p>

    <?php if ($fout): ?>
      <div class="alert alert-error"><?= htmlspecialchars($fout) ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
      <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
      <a href="index.php" class="btn btn-primary btn-full" style="margin-top:12px">→ Naar inloggen</a>
    <?php else: ?>

    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label>Gebruikersnaam *</label>
        <input type="text" name="gebruikersnaam"
               value="<?= htmlspecialchars($_POST['gebruikersnaam'] ?? '') ?>"
               placeholder="bijv. jan_de_vries"
               minlength="3" maxlength="50"
               autofocus required>
        <small style="color:var(--muted);font-size:11px">Letters, cijfers, _, - en . toegestaan</small>
      </div>
      <div class="form-group">
        <label>Wachtwoord * <small style="color:var(--muted)">(minimaal 8 tekens)</small></label>
        <div class="input-wrap">
          <input type="password" id="ww" name="wachtwoord" placeholder="Kies een sterk wachtwoord" minlength="8" required>
          <button type="button" class="toggle-pw" onclick="togglePw('ww')">👁</button>
        </div>
      </div>
      <div class="form-group">
        <label>Herhaal wachtwoord *</label>
        <div class="input-wrap">
          <input type="password" id="ww2" name="wachtwoord2" placeholder="Zelfde wachtwoord nogmaals" minlength="8" required>
          <button type="button" class="toggle-pw" onclick="togglePw('ww2')">👁</button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full">Account aanmaken</button>
    </form>

    <?php endif; ?>

    <p style="text-align:center;margin-top:20px;color:var(--muted);font-size:14px">
      Al een account? <a href="index.php" style="color:var(--accent)">Inloggen</a>
    </p>
  </div>
</div>
<script>
function togglePw(id) {
  const e = document.getElementById(id);
  e.type = e.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
