<?php
require_once 'config.php';
if (!empty($_SESSION['ingelogd'])) { header('Location: dashboard.php'); exit; }
$fout = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gn = trim($_POST['gebruikersnaam'] ?? '');
    $ww = $_POST['wachtwoord'] ?? '';
    if ($gn && $ww) {
        $stmt = db()->prepare("SELECT id, wachtwoord_hash FROM gebruikers WHERE gebruikersnaam = ?");
        $stmt->execute([$gn]);
        $g = $stmt->fetch();
        if ($g && password_verify($ww, $g['wachtwoord_hash'])) {
            $_SESSION['ingelogd'] = true;
            $_SESSION['gebruiker_id'] = $g['id'];
            $_SESSION['gebruikersnaam'] = $gn;
            session_regenerate_id(true);
            header('Location: dashboard.php'); exit;
        } else { $fout = 'Gebruikersnaam of wachtwoord klopt niet.'; }
    } else { $fout = 'Vul alle velden in.'; }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inloggen — Wachtwoord Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <h1>🔐 Wachtwoord Manager</h1>
    <p class="sub">Log in om je wachtwoorden te bekijken</p>
    <?php if ($fout): ?><div class="alert alert-error"><?= htmlspecialchars($fout) ?></div><?php endif; ?>
    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label>Gebruikersnaam</label>
        <input type="text" name="gebruikersnaam" value="<?= htmlspecialchars($_POST['gebruikersnaam'] ?? '') ?>" placeholder="admin" autofocus required>
      </div>
      <div class="form-group">
        <label>Hoofdwachtwoord</label>
        <div class="input-wrap">
          <input type="password" id="ww" name="wachtwoord" placeholder="••••••••" required>
          <button type="button" class="toggle-pw" onclick="t()">👁</button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full">Inloggen</button>
    </form>
    <p style="text-align:center;margin-top:20px;color:var(--muted);font-size:14px">
      Nog geen account? <a href="registreren.php" style="color:var(--accent)">Registreren</a>
    </p>
  </div>
</div>
<script>function t(){const e=document.getElementById('ww');e.type=e.type==='password'?'text':'password';}</script>
</body>
</html>
