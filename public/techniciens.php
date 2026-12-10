<?php
require __DIR__ . '/../inc/bootstrap.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nom = trim((string)($_POST['nom'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $spec = trim((string)($_POST['specialite'] ?? ''));
    if ($nom === '' || mb_strlen($nom) > 80) {
        $errors[] = 'Nom obligatoire (80 caractères maximum).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }
    if ($spec === '' || mb_strlen($spec) > 60) {
        $errors[] = 'Spécialité obligatoire (60 caractères maximum).';
    }
    if (!$errors) {
        try {
            $q = $pdo->prepare('INSERT INTO technicien (nom, email, specialite) VALUES (?,?,?)');
            $q->execute([$nom, $email, $spec]);
            flash('ok', 'Technicien ajouté.');
            redirect('techniciens.php');
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                http_response_code(409);
                $errors[] = 'Cette adresse e-mail existe déjà.';
            } else {
                throw $e;
            }
        }
    } else {
        http_response_code(422);
    }
}
$techs = $pdo->query('SELECT id, nom, email, specialite FROM technicien ORDER BY nom')->fetchAll();
page_header('Techniciens');
foreach ($errors as $e) {
    echo "<p class='err'>" . h($e) . '</p>';
}
?>
<table>
<tr><th>Nom</th><th>E-mail</th><th>Spécialité</th><th></th></tr>
<?php foreach ($techs as $t): ?>
<tr><td><?= h($t['nom']) ?></td><td><?= h($t['email']) ?></td><td><?= h($t['specialite']) ?></td>
<td><form method='post' action='technicien_delete.php'>
  <input type='hidden' name='csrf' value='<?= h(csrf_token()) ?>'>
  <input type='hidden' name='id' value='<?= (int)$t['id'] ?>'>
  <button>Supprimer</button></form></td></tr>
<?php endforeach; ?>
</table>
<h2>Ajouter un technicien</h2>
<form method='post' action='techniciens.php'>
  <input type='hidden' name='csrf' value='<?= h(csrf_token()) ?>'>
  <label>Nom <input name='nom' maxlength='80'></label>
  <label>E-mail <input name='email' maxlength='120'></label>
  <label>Spécialité <input name='specialite' maxlength='60'></label>
  <p><button>Ajouter</button></p>
</form>
<?php page_footer();
