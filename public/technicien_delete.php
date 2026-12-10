<?php
require __DIR__ . '/../inc/bootstrap.php';
require_post();
csrf_check();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide.');
}
try {
    $st = $pdo->prepare('DELETE FROM technicien WHERE id = ?');
    $st->execute([$id]);
    if ($st->rowCount() === 0) {
        not_found();
    }
    flash('ok', 'Technicien supprimé.');
    redirect('techniciens.php');
} catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) !== 1451) {
        throw $e;
    }
    $c = $pdo->prepare('SELECT COUNT(*) FROM ticket WHERE technicien_id = ?');
    $c->execute([$id]);
    http_response_code(409);
    page_header('Suppression impossible');
    echo "<p class='err'>Ce technicien est encore affecté à " . (int)$c->fetchColumn() . " ticket(s). Réaffectez-les d'abord.</p>";
    echo "<p><a href='techniciens.php'>Retour</a></p>";
    page_footer();
}
