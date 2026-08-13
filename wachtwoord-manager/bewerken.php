<?php
require_once 'config.php';
vereisLogin();

$id           = (int)($_GET['id'] ?? 0);
$gebruiker_id = $_SESSION['gebruiker_id'];
$fout         = '';

// Ophalen (alleen eigen records)
$stmt = db()->prepare("SELECT * FROM wachtwoorden WHERE id = ? AND gebruiker_id = ?");
$stmt->execute([$id, $gebruiker_id]);
$pw = $stmt->fetch();

if (!$pw) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $website        = trim($_POST['website'] ?? '');
    $gebruikersnaam = trim($_POST['gebruikersnaam'] ?? '');
    $wachtwoord     = $_POST['wachtwoord'] ?? '';
    $notitie        = trim($_POST['notitie'] ?? '');

    if (!$website || !$gebruikersnaam) {
        $fout = 'Vul website en gebruikersnaam in.';
    } else {
        // Wachtwoord alleen updaten als er iets nieuws is ingevuld
        if ($wachtwoord) {
            $stmt = db()->prepare(
                "UPDATE wachtwoorden SET website=?, gebruikersnaam=?, wachtwoord=?, notitie=? WHERE id=? AND gebruiker_id=?"
            );
            $stmt->execute([$website, $gebruikersnaam, encrypt($wachtwoord), $notitie ?: null, $id, $gebruiker_id]);
        } else {
            $stmt = db()->prepare(
                "UPDATE wachtwoorden SET website=?, gebruikersnaam=?, notitie=? WHERE id=? AND gebruiker_id=?"
            );
            $stmt->execute([$website, $gebruikersnaam, $notitie ?: null, $id, $gebruiker_id]);
        }
        $_SESSION['success'] = "✅ Wachtwoord voor \"$website\" bijgewerkt!";
        header('Location: dashboard.php');
        exit;
    }
}

$huidig_ww = decrypt($pw['wachtwoord']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bewerken — Wachtwoord Manager</title>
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
    <h2>✏️ Bewerken: <?= htmlspecialchars($pw['website']) ?></h2>

    <?php if ($fout): ?>
      <div class="alert alert-error"><?= htmlspecialchars($fout) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label>Website / App naam *</label>
        <input type="text" name="website" value="<?= htmlspecialchars($_POST['website'] ?? $pw['website']) ?>" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Gebruikersnaam / E-mail *</label>
          <input type="text" name="gebruikersnaam" value="<?= htmlspecialchars($_POST['gebruikersnaam'] ?? $pw['gebruikersnaam']) ?>" required>
        </div>
        <div class="form-group">
          <label>Nieuw wachtwoord <span style="color:var(--muted)">(leeg = niet wijzigen)</span></label>
          <div class="gen-wrap">
            <div class="input-wrap" style="flex:1">
              <input type="password" id="wachtwoord" name="wachtwoord" placeholder="Laat leeg om te bewaren">
              <button type="button" class="toggle-pw" onclick="togglePw()">👁</button>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="genereer()" title="Genereer sterk wachtwoord">🎲</button>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label>Notitie</label>
        <textarea name="notitie"><?= htmlspecialchars($_POST['notitie'] ?? $pw['notitie'] ?? '') ?></textarea>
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
  el.type = 'text';
  document.querySelector('.toggle-pw').textContent = '🙈';
}
</script>
</body>
</html>
