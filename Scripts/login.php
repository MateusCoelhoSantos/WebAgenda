<?php
$titulo_pagina = 'Entrar';
include 'includes/auth_top.php';
?>
            <h1>Entrar</h1>
            <p class="lead">Acesse sua conta para gerenciar as reservas.</p>

            <form method="post" action="agenda.php">
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="username" autofocus required>
                </div>
                <div class="mb-2">
                    <label for="senha" class="form-label">Senha</label>
                    <div class="password-field">
                        <input type="password" class="form-control" id="senha" name="senha" autocomplete="current-password" required>
                        <button type="button" data-toggle-password="senha" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="text-end mb-4"><a href="esqueceu_senha.php" class="small">Esqueceu a senha?</a></div>
                <button type="submit" class="btn btn-primary w-100 py-2">Entrar</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">Ainda não tem conta? <a href="index.php?menuop=cadastro">Criar conta</a></p>
<?php include 'includes/auth_bottom.php'; ?>
