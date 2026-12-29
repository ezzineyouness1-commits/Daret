<?php
// daret : gestion dyal daret, data f fichier json
$file = __DIR__ . '/data.json';
$d = file_exists($file) ? json_decode(file_get_contents($file), true)
   : ['montant' => 500, 'membres' => [], 'tour' => 0, 'khelso' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    $n = count($d['membres']);
    if ($a === 'zid') {
        $smiya = trim($_POST['smiya'] ?? '');
        if ($smiya !== '' && !in_array($smiya, $d['membres'])) $d['membres'][] = $smiya;
    } elseif ($a === 'montant') {
        $d['montant'] = max(1, (int) $_POST['montant']);
    } elseif ($a === 'khles') {
        $s = $_POST['smiya'] ?? '';
        if (in_array($s, $d['membres']) && !in_array($s, $d['khelso'])) $d['khelso'][] = $s;
    } elseif ($a === 'bdel') {
        // tbdil nouba: ghir li mazal ma wslat lihom
        $i = (int) $_POST['i'];
        $j = (int) $_POST['j'];
        if ($i >= $d['tour'] && $j >= $d['tour'] && $i < $n && $j < $n) {
            [$d['membres'][$i], $d['membres'][$j]] = [$d['membres'][$j], $d['membres'][$i]];
        }
    } elseif ($a === 'douz' && $n > 0 && count($d['khelso']) === $n && $d['tour'] < $n) {
        $d['tour']++;
        $d['khelso'] = [];
    }
    file_put_contents($file, json_encode($d), LOCK_EX);
    header('Location: index.php');
    exit;
}

function e($s) { return htmlspecialchars($s); }
$n = count($d['membres']);
$salat = $n > 0 && $d['tour'] >= $n;
?>
<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daret</title>
<style>
body{font-family:sans-serif;max-width:480px;margin:auto;padding:16px}
li{margin:8px 0} li form{display:inline}
.nouba{font-weight:bold;color:#0a6b4a}
</style>
<h1>Daret</h1>
<p><?= $d['montant'] ?> DH l wahed, lmjmou3: <?= $d['montant'] * $n ?> DH</p>
<?php if ($salat): ?><p>Daret salat.</p><?php endif; ?>
<ol>
<?php foreach ($d['membres'] as $i => $m): ?>
  <li class="<?= $i === $d['tour'] ? 'nouba' : '' ?>">
    <?= e($m) ?>
    <?php if ($i < $d['tour']): ?> (khda nobtou)<?php endif; ?>
    <?php if (in_array($m, $d['khelso'])): ?> - khelles
    <?php elseif (!$salat): ?>
      <form method="post"><input type="hidden" name="smiya" value="<?= e($m) ?>"><button name="action" value="khles">Khelles</button></form>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ol>
<form method="post"><input name="smiya" placeholder="Smiya" required> <button name="action" value="zid">Zid</button></form>
<form method="post"><input type="number" name="montant" min="1" value="<?= $d['montant'] ?>"> <button name="action" value="montant">Bdel lmablagh</button></form>
<form method="post">Bdel nouba:
  <select name="i"><?php foreach ($d['membres'] as $i => $m) echo "<option value=$i>" . e($m) . "</option>"; ?></select>
  <select name="j"><?php foreach ($d['membres'] as $i => $m) echo "<option value=$i>" . e($m) . "</option>"; ?></select>
  <button name="action" value="bdel">Bdel</button>
</form>
<form method="post"><button name="action" value="douz">Douz l nouba jaya</button></form>
