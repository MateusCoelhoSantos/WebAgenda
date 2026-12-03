<?php
/** Menu lateral (fixo no desktop, offcanvas no celular) + barra superior mobile. */
$menuop_atual = $_GET['menuop'] ?? 'home';
$grupos = [
    'home'        => ['Painel',        'bi-grid-1x2',       ['home']],
    'calendario'  => ['Calendário',    'bi-calendar3',      ['calendario']],
    'agendamento' => ['Agendamentos',  'bi-calendar-check', ['agendamento','cadastroagendamento','editaragendamento']],
    'clientes'    => ['Clientes',      'bi-people',         ['clientes','cadastrocliente','editarcliente']],
    'quartos'     => ['Quartos',       'bi-door-open',      ['quartos','cadastroquarto','editarquarto']],
];
$foto = null;
if (!empty($_SESSION['user_photo']) && is_file(__DIR__ . '/../../Imagens/Usuarios/' . basename($_SESSION['user_photo']))) {
    $foto = '../Imagens/Usuarios/' . rawurlencode(basename($_SESSION['user_photo']));
}
$nome_usuario = $_SESSION['user_name'] ?? 'Usuário';
$iniciais = mb_strtoupper(mb_substr(trim($nome_usuario), 0, 1));
?>
<a class="visually-hidden-focusable" href="#conteudo">Ir para o conteúdo</a>

<div class="app-topbar">
    <button class="btn btn-outline-secondary btn-icon" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menu">
        <i class="bi bi-list fs-5"></i>
    </button>
    <a class="brand" href="agenda.php?menuop=home"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span> WebAgenda</a>
</div>

<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="menuLateral" aria-label="Menu principal">
    <div class="offcanvas-header d-lg-none px-3">
        <span class="fw-semibold">Menu</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Fechar menu"></button>
    </div>
    <div class="offcanvas-body">
        <a class="brand d-none d-lg-flex" href="agenda.php?menuop=home"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span> WebAgenda</a>
        <div class="side-label">Gestão</div>
        <ul class="side-nav">
            <?php foreach ($grupos as $rota => [$rotulo, $icone, $rotas]): $ativo = in_array($menuop_atual, $rotas, true); ?>
                <li><a href="agenda.php?menuop=<?= $rota ?>" <?= $ativo ? 'aria-current="page"' : '' ?>><i class="bi <?= $icone ?>"></i> <?= $rotulo ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="side-foot">
            <button type="button" class="theme-toggle" data-theme-toggle>
                <i class="bi bi-moon-stars" data-theme-icon></i> <span data-theme-label>Tema escuro</span>
            </button>
            <a class="user-chip" href="agenda.php?menuop=perfil" <?= $menuop_atual === 'perfil' ? 'aria-current="page"' : '' ?>>
                <?php if ($foto): ?><img src="<?= $foto ?>" alt=""><?php else: ?><span class="avatar-initials" aria-hidden="true"><?= htmlspecialchars($iniciais) ?></span><?php endif; ?>
                <span><?= htmlspecialchars($nome_usuario) ?><small>Meu perfil</small></span>
            </a>
            <a class="theme-toggle text-decoration-none" href="sair.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </div>
</aside>
