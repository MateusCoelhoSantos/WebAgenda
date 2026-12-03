<?php
/**
 * Proteção CSRF para ações que alteram dados (excluir, finalizar...).
 * Uso na tela:  <form method="post" action="..."><?= csrf_field() ?> ...</form>
 * Uso na ação:  csrf_exigir('agenda.php?menuop=clientes');   // só aceita POST com token válido
 */
function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token()) . '">';
}
function csrf_exigir(string $voltar): void {
    $ok = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
        && hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''));
    if (!$ok) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Ação não autorizada. Recarregue a página e tente de novo.'];
        header('Location: ' . $voltar);
        exit();
    }
}
