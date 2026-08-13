<?php
require_once 'config.php';
vereisLogin();

$fout    = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $website       = trim($_POST['website'] ?? '');
    $gebruikersnaam = trim($_POST['gebruikersnaam'] ?? '');
    $wachtwoord    = $_POST['wachtwoord'] ?? '';
    $notitie       = trim($_POST['notitie'] ?? '');

    if (!$website || !$gebruikersnaam || !$wachtwoord) {
        $fout = 'Vul website, gebruikersnaam en wachtwoord in.';
    } else {
        $stmt = db()->prepare(
            "INSERT INTO wachtwoorden (gebruiker_id, website, gebruikersnaam, wachtwoord, notitie)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $_SESSION['gebruiker_id'],
            $website,
            $gebruikersnaam,
            encrypt($wachtwoord),
            $notitie ?: null
        ]);
        $_SESSION['success'] = "✅ Wachtwoord voor \"$website\" opgeslagen!";
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Toevoegen — Wachtwoord Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <div class="nav-brand">🔐 Wachtwoord Manager</div>
  <div class="nav-links">
    <a href="dashboard.php" class="btn btn-ghost btn-sm">← Terug</a>
  </div>
</nav>

<main>
  <div class="form-card">
    <h2>➕ Wachtwoord toevoegen</h2>

    <?php if ($fout): ?>
      <div class="alert alert-error"><?= htmlspecialchars($fout) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label for="website">Website / App naam *</label>
        <input type="text" id="website" name="website"
               placeholder="bijv. Google, Netflix, Instagram"
               value="<?= htmlspecialchars($_POST['website'] ?? '') ?>" required autofocus>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="gebruikersnaam">Gebruikersnaam / E-mail *</label>
          <input type="text" id="gebruikersnaam" name="gebruikersnaam"
                 placeholder="gebruiker@mail.com"
                 value="<?= htmlspecialchars($_POST['gebruikersnaam'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="wachtwoord">Wachtwoord *</label>
          <div class="gen-wrap">
            <div class="input-wrap" style="flex:1">
              <input type="password" id="wachtwoord" name="wachtwoord"
                     placeholder="Wachtwoord" required>
              <button type="button" class="toggle-pw" onclick="togglePw()">👁</button>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="genereer()" title="Genereer sterk wachtwoord">🎲</button>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label for="notitie">Notitie (optioneel)</label>
        <textarea id="notitie" name="notitie" placeholder="Extra info, herstelcodes, etc."><?= htmlspecialchars($_POST['notitie'] ?? '') ?></textarea>
      </div>

      <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary">💾 Opslaan</button>
        <a href="dashboard.php" class="btn btn-ghost">Annuleren</a>
      </div>
    </form>
  </div>
</main>

<script>
function togglePw() {
  const el = document.getElementById('wachtwoord');
  const btn = el.parentElement.querySelector('.toggle-pw');
  el.type = el.type === 'password' ? 'text' : 'password';
  btn.textContent = el.type === 'password' ? '👁' : '🙈';
}

function genereer() {
  const tekens = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
  let ww = '';
  const arr = new Uint32Array(16);
  crypto.getRandomValues(arr);
  arr.forEach(n => ww += tekens[n % tekens.length]);
  const el = document.getElementById('wachtwoord');
  el.value = ww;
  el.type  = 'text';
  document.querySelector('.toggle-pw').textContent = '🙈';
}
</script>
</body>
</html>
