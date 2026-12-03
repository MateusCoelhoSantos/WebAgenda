<?php
/** Abertura do layout de autenticação (login, cadastro, recuperação). */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include __DIR__ . '/head.php';
$auth_largura = $auth_largura ?? '420px';
?>
<body>
<div class="auth-wrap">
    <aside class="auth-side" aria-hidden="true">
        <a class="brand" href="index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span> WebAgenda</a>
        <div>
            <h2>Reservas, clientes e quartos em um só lugar.</h2>
            <p>Um painel simples para quem administra pousada, hotel ou qualquer espaço com hospedagem.</p>
            <ul class="auth-points">
                <li><i class="bi bi-check2-circle"></i> Calendário com todas as reservas</li>
                <li><i class="bi bi-check2-circle"></i> Aviso de conflito de datas por quarto</li>
                <li><i class="bi bi-check2-circle"></i> Cadastro de clientes e fotos dos quartos</li>
            </ul>
        </div>
        <small style="opacity:.7">&copy; <?= date('Y') ?> WebAgenda</small>
    </aside>
    <main class="auth-main" id="conteudo">
        <div class="auth-topbar">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-theme-toggle aria-label="Alternar tema">
                <i class="bi bi-moon-stars" data-theme-icon></i> <span data-theme-label class="d-none d-sm-inline">Tema escuro</span>
            </button>
        </div>
        <div class="auth-box" style="max-width: <?= htmlspecialchars($auth_largura) ?>">
            <a class="brand auth-mobile-brand" href="index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span> WebAgenda</a>
