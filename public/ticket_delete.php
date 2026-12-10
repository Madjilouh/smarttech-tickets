<?php
require __DIR__ . '/../inc/bootstrap.php';
require_post();
csrf_check();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide.');
}
$st = $pdo->prepare('DELETE FROM ticket WHERE id = ?');
$st->execute([$id]);
if ($st->rowCount() === 0) {
    not_found();
}
flash('ok', 'Ticket supprimé.');
redirect('index.php');
