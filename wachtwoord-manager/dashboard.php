<?php
require_once 'config.php';
vereisLogin();

$zoek = trim($_GET['zoek'] ?? '');
$gebruiker_id = $_SESSION['gebruiker_id'];

$sql = "SELECT * FROM wachtwoorden WHERE gebruiker_id = ?";
$params = [$gebruiker_id];

if ($zoek) {
    $sql .= " AND (website LIKE ? OR gebruikersnaam LIKE ?)";
    $params[] = "%$zoek%";
    $params[] = "%$zoek%";
}

$sql .= " ORDER BY website ASC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$wachtwoorden = $stmt->fetchAll();

// Flashbericht ophalen
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — Wachtwoord Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <div class="nav-brand">🔐 Wachtwoord Manager</div>
  <div class="nav-links">
    <span style="color:var(--muted);font-size:13px">👤 <?= htmlspecialchars($_SESSION['gebruikersnaam']) ?></span>
    <a href="toevoegen.php" class="btn btn-primary btn-sm">+ Toevoegen</a>
    <a href="logout.php" class="btn btn-ghost btn-sm">Uitloggen</a>
  </div>
</nav>

<main>
  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <div class="page-header">
    <h1>Mijn wachtwoorden
      <span style="color:var(--muted);font-size:14px;font-weight:400;margin-left:8px">
        (<?= count($wachtwoorden) ?>)
      </span>
    </h1>
  </div>

  <div class="search-wrap">
    <span class="search-icon">🔍</span>
    <input type="text" id="zoek" placeholder="Zoek op website of gebruikersnaam..."
           value="<?= htmlspecialchars($zoek) ?>"
           oninput="filterKaarten(this.value)">
  </div>

  <?php if (empty($wachtwoorden)): ?>
    <div class="empty">
      <div class="icon">🗝️</div>
      <p><?= $zoek ? 'Geen resultaten voor "' . htmlspecialchars($zoek) . '"' : 'Nog geen wachtwoorden opgeslagen.' ?></p>
      <?php if (!$zoek): ?>
        <a href="toevoegen.php" class="btn btn-primary">+ Eerste wachtwoord toevoegen</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="pw-grid" id="grid">
      <?php foreach ($wachtwoorden as $pw): ?>
        <?php
          $letter    = strtoupper(substr($pw['website'], 0, 1));
          $decrypted = decrypt($pw['wachtwoord']);
        ?>
        <div class="pw-card" data-naam="<?= htmlspecialchars(strtolower($pw['website'] . ' ' . $pw['gebruikersnaam'])) ?>">
          <div class="site-name">
            <span class="site-icon"><?= htmlspecialchars($letter) ?></span>
            <?= htmlspecialchars($pw['website']) ?>
          </div>
          <div class="gebruiker">👤 <?= htmlspecialchars($pw['gebruikersnaam']) ?></div>

          <div class="pw-field">
            <span class="pw-text" id="pw-<?= $pw['id'] ?>">••••••••••••</span>
            <button class="btn btn-icon btn-ghost btn-sm" title="Tonen/verbergen"
                    onclick="toggleToon(<?= $pw['id'] ?>, '<?= htmlspecialchars(addslashes($decrypted)) ?>')">👁</button>
            <button class="btn btn-icon btn-ghost btn-sm copy-btn" title="Kopiëren"
                    onclick="kopieer('<?= htmlspecialchars(addslashes($decrypted)) ?>', this)">
              📋
              <span class="copy-tip">Gekopieerd!</span>
            </button>
          </div>

          <?php if ($pw['notitie']): ?>
            <p style="font-size:12px;color:var(--muted);margin-bottom:12px">
              📝 <?= htmlspecialchars($pw['notitie']) ?>
            </p>
          <?php endif; ?>

          <div class="pw-actions">
            <a href="bewerken.php?id=<?= $pw['id'] ?>" class="btn btn-ghost btn-sm">✏️ Bewerken</a>
            <a href="verwijderen.php?id=<?= $pw['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Wachtwoord verwijderen voor <?= htmlspecialchars($pw['website']) ?>?')">🗑️ Verwijderen</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<script>
// Wachtwoord tonen/verbergen
const zichtbaar = {};
function toggleToon(id, ww) {
  const el = document.getElementById('pw-' + id);
  zichtbaar[id] = !zichtbaar[id];
  el.textContent = zichtbaar[id] ? ww : '••••••••••••';
  el.classList.toggle('visible', zichtbaar[id]);
}

// Kopiëren naar klembord
function kopieer(ww, btn) {
  navigator.clipboard.writeText(ww).then(() => {
    const tip = btn.querySelector('.copy-tip');
    tip.classList.add('show');
    setTimeout(() => tip.classList.remove('show'), 1800);
  });
}

// Live zoeken (client-side)
function filterKaarten(zoek) {
  const term = zoek.toLowerCase();
  document.querySelectorAll('.pw-card').forEach(card => {
    card.style.display = card.dataset.naam.includes(term) ? '' : 'none';
  });
}
</script>
</body>
</html>
