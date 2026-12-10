<?php
declare(strict_types=1);

function h(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Jeton de formulaire invalide.');
    }
}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Méthode non autorisée.');
    }
}
function flash(string $type, string $msg): void {
    $_SESSION['flash'] = [$type, $msg];
}
function redirect(string $url): void {
    header('Location: ' . $url, true, 303);
    exit;
}
function not_found(): void {
    http_response_code(404);
    readfile($_SERVER['DOCUMENT_ROOT'] . '/404.html');
    exit;
}
function page_header(string $titre): void {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    ?>
<!doctype html>
<html lang='fr'><head><meta charset='utf-8'><title><?= h($titre) ?> - SmartTech</title>
<style>body{font-family:sans-serif;margin:0}header{background:#0a4d8c;color:#fff;padding:12px 24px}header a{color:#fff;margin-right:16px}main{padding:24px}.ok{color:#0a7a2f}.err{color:#b00020}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:6px 10px}label{display:block;margin-top:10px}</style></head>
<body><header><strong>SmartTech</strong> &nbsp; <a href='index.php'>Tickets</a><a href='techniciens.php'>Techniciens</a></header>
<main><h1><?= h($titre) ?></h1>
<?php if ($f): ?><p class='<?= $f[0] === 'ok' ? 'ok' : 'err' ?>'><?= h($f[1]) ?></p><?php endif; ?>
<?php
}
function page_footer(): void {
    echo '</main></body></html>';
}
