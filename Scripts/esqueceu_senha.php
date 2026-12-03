<?php
$titulo_pagina = 'Recuperar senha';
include 'includes/auth_top.php';
?>
            <h1>Recuperar senha</h1>
            <p class="lead">Informe o e-mail da sua conta e enviaremos um link para criar uma nova senha.</p>

            <form method="post" action="processa_recuperacao.php">
                <div class="mb-4">
                    <label for="email" class="form-label">E-mail de cadastro</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="voce@exemplo.com" autocomplete="email" autofocus required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Enviar link de recuperação</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0"><a href="index.php?menuop=login"><i class="bi bi-arrow-left"></i> Voltar para o login</a></p>
<?php include 'includes/auth_bottom.php'; ?>
