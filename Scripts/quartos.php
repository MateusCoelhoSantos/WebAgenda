<?php
include_once("conexao.php");
include_once("includes/csrf.php");

$pesquisa = trim($_GET['pesquisa'] ?? '');
$quantidade = 12;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$inicio = ($pagina - 1) * $quantidade;
$termo = "%" . $pesquisa . "%";
$h = fn($v) => htmlspecialchars((string)$v);

$stmt = mysqli_prepare($conexao, "SELECT COUNT(id_quarto) AS total FROM quartos WHERE excluido <> 1 AND (num_quarto = ? OR nome_quarto LIKE ?)");
mysqli_stmt_bind_param($stmt, 'ss', $pesquisa, $termo);
mysqli_stmt_execute($stmt);
$numtotal = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$totalpagina = max(1, (int) ceil($numtotal / $quantidade));

$sql = "SELECT q.id_quarto, q.num_quarto, q.nome_quarto, q.capacidade_adultos, q.capacidade_criancas,
               q.preco_diaria, q.status, q.descricao, q.tem_wifi, q.tem_ar_condicionado, q.tem_tv,
               (SELECT qi.nome_arquivo FROM quarto_imagens qi WHERE qi.id_quarto = q.id_quarto LIMIT 1) AS imagem_principal
        FROM quartos q
        WHERE q.excluido <> 1 AND (q.num_quarto = ? OR q.nome_quarto LIKE ?)
        ORDER BY CAST(q.num_quarto AS UNSIGNED) ASC LIMIT ?, ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'ssii', $pesquisa, $termo, $inicio, $quantidade);
mysqli_stmt_execute($stmt);
$quartos = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$status = [0 => ['Disponível', 'bg-success'], 1 => ['Ocupado', 'bg-danger'], 2 => ['Limpeza', 'bg-info'], 3 => ['Manutenção', 'bg-warning']];
?>
<div class="page-header">
    <div>
        <h1>Quartos</h1>
        <p><?= $numtotal ?> <?= $numtotal === 1 ? 'quarto' : 'quartos' ?><?= $pesquisa !== '' ? ' para “' . $h($pesquisa) . '”' : ' cadastrados' ?></p>
    </div>
    <div class="page-actions">
        <a href="agenda.php?menuop=cadastroquarto" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo quarto</a>
    </div>
</div>

<div class="card mb-3"><form class="toolbar border-0" method="get" action="agenda.php">
    <input type="hidden" name="menuop" value="quartos">
    <div class="grow">
        <label for="pesquisa" class="form-label">Buscar</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input class="form-control" type="search" id="pesquisa" name="pesquisa" placeholder="Número ou nome do quarto" value="<?= $h($pesquisa) ?>">
        </div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Buscar</button>
        <?php if ($pesquisa !== ''): ?><a class="btn btn-outline-secondary" href="agenda.php?menuop=quartos">Limpar</a><?php endif; ?>
    </div>
</form></div>

<?php if (!$quartos): ?>
    <div class="card"><div class="empty-state">
        <i class="bi bi-door-open"></i>
        <strong><?= $pesquisa !== '' ? 'Nenhum quarto encontrado' : 'Nenhum quarto cadastrado' ?></strong>
        <?= $pesquisa !== '' ? 'Confira o número ou limpe a busca.' : 'Cadastre os quartos com diária, capacidade e fotos.' ?>
        <div class="mt-3"><a class="btn btn-primary btn-sm" href="agenda.php?menuop=cadastroquarto"><i class="bi bi-plus-lg"></i> Novo quarto</a></div>
    </div></div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($quartos as $q):
        $foto = "../Imagens/Quartos/" . ($q['imagem_principal'] ?? '');
        $tem_foto = !empty($q['imagem_principal']) && is_file($foto);
        [$st_txt, $st_cls] = $status[$q['status']] ?? ['—', 'bg-secondary'];
        $id = (int)$q['id_quarto'];
    ?>
    <div class="col-sm-6 col-xl-4">
        <article class="card room-card">
            <div class="room-media">
                <?php if ($tem_foto): ?>
                    <img src="<?= $h($foto) ?>" alt="Foto do quarto <?= $h($q['num_quarto']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="room-ph"><i class="bi bi-image"></i><span>Sem foto</span></div>
                <?php endif; ?>
                <span class="room-num">Quarto <?= $h($q['num_quarto']) ?></span>
            </div>
            <div class="room-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h2 class="h3"><?= $h($q['nome_quarto']) ?></h2>
                    <span class="badge <?= $st_cls ?>"><?= $h($st_txt) ?></span>
                </div>
                <div class="room-price">R$ <?= number_format($q['preco_diaria'], 2, ',', '.') ?> <small>/ diária</small></div>
                <div class="amenities">
                    <span class="amenity"><i class="bi bi-person"></i> <?= (int)$q['capacidade_adultos'] ?> adulto(s)<?= $q['capacidade_criancas'] > 0 ? ' + ' . (int)$q['capacidade_criancas'] . ' cr.' : '' ?></span>
                    <?php if ($q['tem_wifi']): ?><span class="amenity"><i class="bi bi-wifi"></i> Wi-Fi</span><?php endif; ?>
                    <?php if ($q['tem_ar_condicionado']): ?><span class="amenity"><i class="bi bi-snow"></i> Ar</span><?php endif; ?>
                    <?php if ($q['tem_tv']): ?><span class="amenity"><i class="bi bi-tv"></i> TV</span><?php endif; ?>
                </div>
                <?php if (!empty($q['descricao'])): ?>
                    <p class="small text-muted mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?= $h($q['descricao']) ?></p>
                <?php endif; ?>
                <div class="room-foot">
                    <a class="btn btn-outline-secondary btn-sm flex-grow-1" href="agenda.php?menuop=editarquarto&idquarto=<?= $id ?>"><i class="bi bi-pencil"></i> Editar</a>
                    <form method="post" action="agenda.php?menuop=excluirquarto"><?= csrf_field() ?><input type="hidden" name="idquarto" value="<?= $id ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm btn-icon" aria-label="Excluir quarto <?= $h($q['num_quarto']) ?>"
                           data-confirm="Excluir quarto?" data-confirm-text="O quarto <?= $h($q['num_quarto']) ?> será removido. Esta ação não pode ser desfeita." data-danger><i class="bi bi-trash3"></i></button></form>
                </div>
            </div>
        </article>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($totalpagina > 1):
    $qs = fn($p) => http_build_query(['menuop' => 'quartos', 'pesquisa' => $pesquisa, 'pagina' => $p]); ?>
<nav class="d-flex justify-content-center mt-4" aria-label="Paginação"><ul class="pagination mb-0">
    <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs($pagina - 1) ?>">Anterior</a></li>
    <?php for ($i = max(1, $pagina - 2); $i <= min($totalpagina, $pagina + 2); $i++): ?>
        <li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="?<?= $qs($i) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
    <li class="page-item <?= $pagina >= $totalpagina ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs($pagina + 1) ?>">Próxima</a></li>
</ul></nav>
<?php endif; ?>
<?php endif; ?>
