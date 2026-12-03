<?php
include_once("conexao.php");
include_once("funcoes.php");
include_once("includes/csrf.php");

// Filtros via GET: assim a paginação e os links compartilháveis mantêm a busca.
$pesquisa      = trim($_GET['pesquisa'] ?? '');
$dataini       = $_GET['dataini'] ?? '';
$datafin       = $_GET['datafin'] ?? '';
$status_filtro = $_GET['status_filtro'] ?? '0';
if (!in_array($status_filtro, ['0', '1', 'all'], true)) { $status_filtro = '0'; }
$data_ok = fn($d) => (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);

$quantidade = 10;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$inicio = ($pagina - 1) * $quantidade;

$from  = "FROM reservas r
          INNER JOIN pessoas p ON r.id_pessoa = p.id_pessoa
          INNER JOIN quartos q ON r.id_quarto = q.id_quarto
          LEFT JOIN endereco e ON p.id_pessoa = e.id_pessoa";
$where = ["r.excluido <> 1"];
$types = '';
$params = [];

if ($pesquisa !== '') {
    $where[] = "(q.num_quarto = ? OR p.nome LIKE ?)";
    $types .= 'ss'; $params[] = $pesquisa; $params[] = "%$pesquisa%";
}
if ($data_ok($dataini)) { $where[] = "DATE(r.horariofin) >= ?"; $types .= 's'; $params[] = $dataini; }
if ($data_ok($datafin)) { $where[] = "DATE(r.horarioini) <= ?"; $types .= 's'; $params[] = $datafin; }
if ($status_filtro !== 'all') { $where[] = "r.finalizado = ?"; $types .= 'i'; $params[] = (int)$status_filtro; }
$where_sql = "WHERE " . implode(" AND ", $where);

$stmt = mysqli_prepare($conexao, "SELECT COUNT(r.id_reserva) AS total $from $where_sql");
if ($types !== '') { mysqli_stmt_bind_param($stmt, $types, ...$params); }
mysqli_stmt_execute($stmt);
$numtotal = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$totalpagina = max(1, (int) ceil($numtotal / $quantidade));

$sql = "SELECT r.*, p.nome, p.cpfcnpj, p.telefone, p.email, p.nasc,
               e.rua, e.numero, e.bairro, e.cidade, e.uf, e.cep, e.complemento,
               q.num_quarto, q.nome_quarto, q.preco_diaria, q.tem_wifi, q.capacidade_adultos, q.capacidade_criancas, q.tem_ar_condicionado, q.tem_tv,
               (SELECT qi.nome_arquivo FROM quarto_imagens qi WHERE qi.id_quarto = q.id_quarto LIMIT 1) AS imagem_quarto
        $from $where_sql ORDER BY r.horarioini ASC LIMIT ?, ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, $types . 'ii', ...array_merge($params, [$inicio, $quantidade]));
mysqli_stmt_execute($stmt);
$reservas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$filtros_ativos = $pesquisa !== '' || $data_ok($dataini) || $data_ok($datafin) || $status_filtro !== '0';
$qs = fn(array $extra) => http_build_query(array_merge(['menuop' => 'agendamento', 'pesquisa' => $pesquisa, 'dataini' => $dataini, 'datafin' => $datafin, 'status_filtro' => $status_filtro], $extra));
$h = fn($v) => htmlspecialchars((string)$v);
?>
<div class="page-header">
    <div>
        <h1>Agendamentos</h1>
        <p><?= $numtotal ?> <?= $numtotal === 1 ? 'reserva encontrada' : 'reservas encontradas' ?></p>
    </div>
    <div class="page-actions">
        <a href="agenda.php?menuop=calendario" class="btn btn-outline-secondary"><i class="bi bi-calendar3"></i> Calendário</a>
        <a href="agenda.php?menuop=cadastroagendamento" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo agendamento</a>
    </div>
</div>

<div class="card">
    <form class="toolbar" method="get" action="agenda.php">
        <input type="hidden" name="menuop" value="agendamento">
        <div class="grow">
            <label for="pesquisa" class="form-label">Buscar</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" type="search" id="pesquisa" name="pesquisa" placeholder="Nome do cliente ou nº do quarto" value="<?= $h($pesquisa) ?>">
            </div>
        </div>
        <div><label for="dataini" class="form-label">De</label><input class="form-control" type="date" name="dataini" id="dataini" value="<?= $h($dataini) ?>"></div>
        <div><label for="datafin" class="form-label">Até</label><input class="form-control" type="date" name="datafin" id="datafin" value="<?= $h($datafin) ?>"></div>
        <div>
            <label for="status_filtro" class="form-label">Situação</label>
            <select class="form-select" name="status_filtro" id="status_filtro">
                <option value="0" <?= $status_filtro === '0' ? 'selected' : '' ?>>Ativos</option>
                <option value="1" <?= $status_filtro === '1' ? 'selected' : '' ?>>Finalizados</option>
                <option value="all" <?= $status_filtro === 'all' ? 'selected' : '' ?>>Todos</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Filtrar</button>
            <?php if ($filtros_ativos): ?><a class="btn btn-outline-secondary" href="agenda.php?menuop=agendamento">Limpar</a><?php endif; ?>
        </div>
    </form>

    <?php if (!$reservas): ?>
        <div class="empty-state">
            <i class="bi bi-calendar-x"></i>
            <strong><?= $filtros_ativos ? 'Nenhuma reserva com esses filtros' : 'Nenhuma reserva ativa' ?></strong>
            <?= $filtros_ativos ? 'Tente ampliar o período ou limpar a busca.' : 'Crie o primeiro agendamento para começar.' ?>
            <div class="mt-3"><a class="btn btn-primary btn-sm" href="agenda.php?menuop=cadastroagendamento"><i class="bi bi-plus-lg"></i> Novo agendamento</a></div>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th>Cliente</th><th>Período</th><th>Situação</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($reservas as $r):
                $foto = "../Imagens/Quartos/" . ($r['imagem_quarto'] ?? '');
                $tem_foto = !empty($r['imagem_quarto']) && is_file($foto);
                $id = (int)$r['id_reserva'];
                $linhas_end = array_filter([
                    trim(($r['rua'] ?? '') . ($r['numero'] ? ', ' . $r['numero'] : '') . ($r['complemento'] ? ' (' . $r['complemento'] . ')' : '')),
                    trim(($r['bairro'] ?? '') . ($r['cidade'] ? ' · ' . $r['cidade'] : '') . ($r['uf'] ? '/' . $r['uf'] : '')),
                    !empty($r['cep']) ? 'CEP ' . $r['cep'] : '',
                ]);
            ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= $h($r['nome']) ?></div>
                        <div class="small text-muted">Quarto <?= $h($r['num_quarto']) ?> · <?= $h($r['nome_quarto']) ?></div>
                    </td>
                    <td class="tabular text-nowrap">
                        <?= date("d/m H:i", strtotime($r['horarioini'])) ?><br>
                        <span class="text-muted small">até <?= date("d/m H:i", strtotime($r['horariofin'])) ?></span>
                    </td>
                    <td><?= $r['finalizado'] == 0 ? '<span class="badge bg-success">Ativo</span>' : '<span class="badge bg-secondary">Finalizado</span>' ?></td>
                    <td class="table-actions">
                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes<?= $id ?>" aria-expanded="false" aria-controls="detalhes<?= $id ?>">
                            <i class="bi bi-chevron-down"></i> <span class="d-none d-md-inline">Detalhes</span>
                        </button>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-secondary btn-sm btn-icon" data-bs-toggle="dropdown" data-bs-strategy="fixed" aria-expanded="false" aria-label="Mais ações para <?= $h($r['nome']) ?>"><i class="bi bi-three-dots"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if ($r['finalizado'] == 0): ?>
                                <li><form method="post" action="agenda.php?menuop=finalizaragendamento"><?= csrf_field() ?><input type="hidden" name="idreserva" value="<?= $id ?>">
                                    <button type="submit" class="dropdown-item" data-confirm="Finalizar agendamento?" data-confirm-text="A reserva será marcada como concluída e o quarto será liberado." data-confirm-label="Sim, finalizar"><i class="bi bi-check2-circle me-2"></i>Finalizar</button></form></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="agenda.php?menuop=editaragendamento&idreserva=<?= $id ?>"><i class="bi bi-pencil me-2"></i>Editar</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><form method="post" action="agenda.php?menuop=excluiragendamento"><?= csrf_field() ?><input type="hidden" name="idreserva" value="<?= $id ?>">
                                    <button type="submit" class="dropdown-item text-danger" data-confirm="Excluir agendamento?" data-confirm-text="Esta ação não pode ser desfeita." data-danger><i class="bi bi-trash3 me-2"></i>Excluir</button></form></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <tr class="collapse-row">
                    <td colspan="4">
                        <div id="detalhes<?= $id ?>" class="collapse">
                            <div class="detail-panel">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <?php if ($tem_foto): ?><img src="<?= $h($foto) ?>" alt="Foto do quarto <?= $h($r['num_quarto']) ?>" class="details-img mb-3" loading="lazy"><?php endif; ?>
                                        <h6>Quarto</h6>
                                        <dl>
                                            <dt>Diária</dt><dd>R$ <?= number_format($r['preco_diaria'], 2, ',', '.') ?></dd>
                                            <dt>Capacidade</dt><dd><?= (int)$r['capacidade_adultos'] ?> adulto(s)<?= $r['capacidade_criancas'] > 0 ? ' + ' . (int)$r['capacidade_criancas'] . ' criança(s)' : '' ?></dd>
                                            <dt>Comodidades</dt><dd><?php
                                                $c = [];
                                                if ($r['tem_wifi']) $c[] = 'Wi-Fi';
                                                if ($r['tem_ar_condicionado']) $c[] = 'Ar-condicionado';
                                                if ($r['tem_tv']) $c[] = 'TV';
                                                echo $c ? implode(', ', $c) : 'Nenhuma'; ?></dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-4">
                                        <h6>Cliente</h6>
                                        <dl>
                                            <dt>CPF/CNPJ</dt><dd><?= $h(formatarCpfCnpj($r['cpfcnpj'])) ?></dd>
                                            <dt>Telefone</dt><dd><?= $h(formatarTelefone($r['telefone'])) ?></dd>
                                            <dt>E-mail</dt><dd><?= $h($r['email'] ?: 'Não informado') ?></dd>
                                            <dt>Nascimento</dt><dd><?= $r['nasc'] ? date("d/m/Y", strtotime($r['nasc'])) : '—' ?></dd>
                                            <dt>Endereço</dt><dd><?= $linhas_end ? implode('<br>', array_map($h, $linhas_end)) : 'Não cadastrado' ?></dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-4">
                                        <h6>Reserva #<?= $id ?></h6>
                                        <dl>
                                            <dt>Entrada</dt><dd><?= date("d/m/Y H:i", strtotime($r['horarioini'])) ?></dd>
                                            <dt>Saída</dt><dd><?= date("d/m/Y H:i", strtotime($r['horariofin'])) ?></dd>
                                            <dt>Pessoas</dt><dd><?= (int)$r['quant_pessoas'] ?></dd>
                                            <dt>Valor</dt><dd class="fw-semibold">R$ <?= number_format($r['valor'], 2, ',', '.') ?></dd>
                                            <?php if (!empty($r['obs'])): ?><dt>Observação</dt><dd><?= nl2br($h($r['obs'])) ?></dd><?php endif; ?>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalpagina > 1): ?>
    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="text-muted small">Página <?= $pagina ?> de <?= $totalpagina ?></span>
        <nav aria-label="Paginação"><ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs(['pagina' => $pagina - 1]) ?>">Anterior</a></li>
            <?php for ($i = max(1, $pagina - 2); $i <= min($totalpagina, $pagina + 2); $i++): ?>
                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="?<?= $qs(['pagina' => $i]) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= $pagina >= $totalpagina ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs(['pagina' => $pagina + 1]) ?>">Próxima</a></li>
        </ul></nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
