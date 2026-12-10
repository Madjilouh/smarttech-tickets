<?php
require __DIR__ . '/../inc/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Méthode non autorisée.');
}
$priorites = ['basse', 'moyenne', 'haute', 'critique'];
$statuts = ['ouvert', 'en_cours', 'resolu', 'clos'];
$techs = $pdo->query('SELECT id, nom FROM technicien ORDER BY nom')->fetchAll();

$src = $method === 'POST' ? $_POST : $_GET;
$id = null;
$row = ['titre' => '', 'description' => '', 'priorite' => 'moyenne', 'statut' => 'ouvert', 'technicien_id' => null];
if (isset($src['id']) && $src['id'] !== '') {
    $id = filter_var($src['id'], FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        http_response_code(400);
        exit('Identifiant invalide.');
    }
    $st = $pdo->prepare('SELECT * FROM ticket WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        not_found();
    }
}

$errors = [];
if ($method === 'POST') {
    csrf_check();
    $titre = trim((string)($_POST['titre'] ?? ''));
    $desc = trim((string)($_POST['description'] ?? ''));
    $prio = (string)($_POST['priorite'] ?? '');
    $stat = (string)($_POST['statut'] ?? '');
    $tid = ($_POST['technicien_id'] ?? '') === '' ? null : filter_var($_POST['technicien_id'], FILTER_VALIDATE_INT);

    if ($titre === '' || mb_strlen($titre) > 120) {
        $errors[] = 'Le titre est obligatoire (120 caractères maximum).';
    }
    if (!in_array($prio, $priorites, true)) {
        $errors[] = 'Priorité invalide.';
    }
    if (!in_array($stat, $statuts, true)) {
        $errors[] = 'Statut invalide.';
    }
    if ($tid === false) {
        $errors[] = 'Technicien invalide.';
    } elseif ($tid !== null) {
        $c = $pdo->prepare('SELECT COUNT(*) FROM technicien WHERE id = ?');
        $c->execute([$tid]);
        if ((int)$c->fetchColumn() === 0) {
            $errors[] = 'Technicien inexistant.';
        }
    }

    if (!$errors) {
        if ($id) {
            $q = $pdo->prepare('UPDATE ticket SET titre=?, description=?, priorite=?, statut=?, technicien_id=? WHERE id=?');
            $q->execute([$titre, $desc, $prio, $stat, $tid, $id]);
            flash('ok', 'Ticket modifié.');
        } else {
            $q = $pdo->prepare('INSERT INTO ticket (titre, description, priorite, statut, technicien_id) VALUES (?,?,?,?,?)');
            $q->execute([$titre, $desc, $prio, $stat, $tid]);
            flash('ok', 'Ticket créé.');
        }
        redirect('index.php');
    }
    http_response_code(422);
    $row = ['titre' => $titre, 'description' => $desc, 'priorite' => $prio, 'statut' => $stat, 'technicien_id' => $tid];
}

page_header($id ? 'Modifier le ticket' : 'Nouveau ticket');
foreach ($errors as $e) {
    echo "<p class='err'>" . h($e) . '</p>';
}
?>
<form method='post' action='ticket_form.php'>
  <input type='hidden' name='csrf' value='<?= h(csrf_token()) ?>'>
  <?php if ($id): ?><input type='hidden' name='id' value='<?= (int)$id ?>'><?php endif; ?>
  <label>Titre <input name='titre' maxlength='120' value='<?= h($row['titre']) ?>'></label>
  <label>Description <textarea name='description'><?= h($row['description']) ?></textarea></label>
  <label>Priorité <select name='priorite'>
    <?php foreach ($priorites as $p): ?><option <?= $row['priorite'] === $p ? 'selected' : '' ?>><?= h($p) ?></option><?php endforeach; ?>
  </select></label>
  <label>Statut <select name='statut'>
    <?php foreach ($statuts as $s): ?><option <?= $row['statut'] === $s ? 'selected' : '' ?>><?= h($s) ?></option><?php endforeach; ?>
  </select></label>
  <label>Technicien <select name='technicien_id'>
    <option value=''>Non affecté</option>
    <?php foreach ($techs as $t): ?><option value='<?= (int)$t['id'] ?>' <?= (string)$row['technicien_id'] === (string)$t['id'] ? 'selected' : '' ?>><?= h($t['nom']) ?></option><?php endforeach; ?>
  </select></label>
  <p><button>Enregistrer</button> <a href='index.php'>Annuler</a></p>
</form>
<?php page_footer();
