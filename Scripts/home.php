<?php
$titulo_pagina = 'Reservas sem planilha';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include __DIR__ . '/includes/head.php';
?>
<body>
<div class="container">
    <nav class="land-nav" aria-label="Principal">
        <a class="brand px-0" href="index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span> WebAgenda</a>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-icon" data-theme-toggle aria-label="Alternar tema"><i class="bi bi-moon-stars" data-theme-icon></i></button>
            <a class="btn btn-outline-secondary d-none d-sm-inline-flex" href="index.php?menuop=cadastro">Criar conta</a>
            <a class="btn btn-primary" href="index.php?menuop=login">Entrar</a>
        </div>
    </nav>

    <section class="land-hero">
        <h1>Reservas, clientes e quartos sem planilha.</h1>
        <p class="lead mt-3">O WebAgenda reúne o calendário, o cadastro de hóspedes e a ocupação dos quartos em um painel simples, feito para pousadas e pequenos hotéis.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="index.php?menuop=cadastro" class="btn btn-primary btn-lg">Começar agora</a>
            <a href="index.php?menuop=login" class="btn btn-outline-secondary btn-lg">Já tenho conta</a>
        </div>
    </section>

    <section class="row g-3 pb-5" aria-label="Recursos">
        <div class="col-md-4"><div class="card feature">
            <span class="stat-icon"><i class="bi bi-calendar3"></i></span>
            <h3>Calendário de reservas</h3>
            <p>Veja o mês inteiro, a semana ou uma lista. O sistema avisa quando duas reservas disputam o mesmo quarto.</p>
        </div></div>
        <div class="col-md-4"><div class="card feature">
            <span class="stat-icon"><i class="bi bi-people"></i></span>
            <h3>Cadastro de clientes</h3>
            <p>Dados de contato, documento e endereço de cada hóspede, a um clique de qualquer reserva.</p>
        </div></div>
        <div class="col-md-4"><div class="card feature">
            <span class="stat-icon"><i class="bi bi-door-open"></i></span>
            <h3>Quartos com fotos</h3>
            <p>Diária, capacidade e comodidades de cada quarto, com galeria de imagens e mapa de ocupação.</p>
        </div></div>
    </section>
    <footer class="py-4 text-center text-muted small border-top">&copy; <?= date('Y') ?> WebAgenda</footer>
</div>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
