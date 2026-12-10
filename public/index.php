<?php
require __DIR__ . '/../inc/bootstrap.php';

$q = trim((string)($_GET['q'] ?? ''));
$sql = 'SELECT t.id, t.titre, t.priorite, t.statut, t.date_creation, tc.nom AS technicien '
     . 'FROM ticket t LEFT JOIN technicien tc ON tc.id = t.technicien_id';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE t.titre LIKE ? OR t.description LIKE ? OR tc.nom LIKE ?';
    $params = array_fill(0, 3, '%' . $q . '%');
}
$st = $pdo->prepare($sql . ' ORDER BY t.id DESC');
$st->execute($params);
$tickets = $st->fetchAll();

page_header('Tickets');
?>
<form method='get' action='index.php'>
  <input name='q' value='<?= h($q) ?>' placeholder='Rechercher'>
  <button>Rechercher</button> <a href='ticket_form.php'>Nouveau ticket</a>
</form>
<table>
<tr><th>N°</th><th>Titre</th><th>Priorité</th><th>Statut</th><th>Technicien</th><th>Créé le</th><th></th></tr>
<?php foreach ($tickets as $t): ?>
<tr>
  <td><?= h((string)$t['id']) ?></td>
  <td><?= h($t['titre']) ?></td>
  <td><?= h($t['priorite']) ?></td>
  <td><?= h($t['statut']) ?></td>
  <td><?= h($t['technicien'] ?? 'Non affecté') ?></td>
  <td><?= h($t['date_creation']) ?></td>
  <td>
    <a href='ticket_form.php?id=<?= (int)$t['id'] ?>'>Modifier</a>
    <form method='post' action='ticket_delete.php' style='display:inline'>
      <input type='hidden' name='csrf' value='<?= h(csrf_token()) ?>'>
      <input type='hidden' name='id' value='<?= (int)$t['id'] ?>'>
      <button>Supprimer</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php page_footer();
