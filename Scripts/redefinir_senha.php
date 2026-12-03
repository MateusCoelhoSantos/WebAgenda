<?php
// A forma correta e segura de garantir que a sessão está ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("conexao.php"); 

$token_valido = false;
$token = $_GET['token'] ?? '';

if (!empty($token)) {
    $sql = "SELECT id_usuario FROM usuarios WHERE reset_token = ? AND token_expira_em > NOW()";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $token_valido = true;
    }
}
?>
<?php
$titulo_pagina = 'Redefinir senha';
include 'includes/auth_top.php';
?>
<?php if ($token_valido): ?>
            <h1>Crie uma nova senha</h1>
            <p class="lead">Escolha uma senha que você ainda não usa em outros lugares.</p>
            <form method="post" action="atualiza_senha.php">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label for="nova_senha" class="form-label">Nova senha</label>
                    <div class="password-field">
                        <input type="password" class="form-control" id="nova_senha" name="nova_senha" autocomplete="new-password" required>
                        <button type="button" data-toggle-password="nova_senha" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="confirma_senha" class="form-label">Confirmar nova senha</label>
                    <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Salvar nova senha</button>
            </form>
<?php else: ?>
            <div class="empty-state px-0">
                <i class="bi bi-link-45deg" style="color:var(--wa-danger)"></i>
                <strong>Link inválido ou expirado</strong>
                Este link de recuperação não vale mais. Peça um novo para continuar.
                <div class="mt-4 d-grid gap-2">
                    <a href="esqueceu_senha.php" class="btn btn-primary">Pedir novo link</a>
                    <a href="index.php?menuop=login" class="btn btn-outline-secondary">Voltar para o login</a>
                </div>
            </div>
<?php endif; ?>
<?php include 'includes/auth_bottom.php'; ?>
