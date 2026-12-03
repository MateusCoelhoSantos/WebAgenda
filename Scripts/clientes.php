<?php
include_once("conexao.php");
include_once("funcoes.php");
include_once("includes/csrf.php");

$pesquisa = trim($_GET['pesquisa'] ?? '');
$quantidade = 10;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$inicio = ($pagina - 1) * $quantidade;
$termo = "%" . $pesquisa . "%";
$h = fn($v) => htmlspecialchars((string)$v);

$stmt = mysqli_prepare($conexao, "SELECT COUNT(p.id_pessoa) AS total FROM pessoas p WHERE p.excluido <> 1 AND p.tipopessoa = 1 AND (p.id_pessoa = ? OR p.nome LIKE ?)");
mysqli_stmt_bind_param($stmt, 'ss', $pesquisa, $termo);
mysqli_stmt_execute($stmt);
$numtotal = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$totalpagina = max(1, (int) ceil($numtotal / $quantidade));

$sql = "SELECT p.id_pessoa, p.nome, p.cpfcnpj, p.telefone, p.email, p.f_j, p.genero, p.rgie,
               e.rua, e.numero, e.bairro, e.cidade, e.uf, e.cep, e.complemento,
               DATE_FORMAT(p.nasc, '%d/%m/%Y') AS data_nasc
        FROM pessoas p LEFT JOIN endereco e ON p.id_pessoa = e.id_pessoa
        WHERE p.excluido <> 1 AND p.tipopessoa = 1 AND (p.id_pessoa = ? OR p.nome LIKE ?)
        ORDER BY p.nome ASC LIMIT ?, ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'ssii', $pesquisa, $termo, $inicio, $quantidade);
mysqli_stmt_execute($stmt);
$clientes = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
$generos = ['M' => 'Masculino', 'F' => 'Feminino', 'N' => 'Não informado'];
?>
<div class="page-header">
    <div>
        <h1>Clientes</h1>
        <p><?= $numtotal ?> <?= $numtotal === 1 ? 'cliente' : 'clientes' ?><?= $pesquisa !== '' ? ' para “' . $h($pesquisa) . '”' : ' cadastrados' ?></p>
    </div>
    <div class="page-actions">
        <a href="agenda.php?menuop=cadastrocliente" class="btn btn-primary"><i class="bi bi-person-plus"></i> Novo cliente</a>
    </div>
</div>

<div class="card">
    <form class="toolbar" method="get" action="agenda.php">
        <input type="hidden" name="menuop" value="clientes">
        <div class="grow">
            <label for="pesquisa" class="form-label">Buscar</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" type="search" id="pesquisa" name="pesquisa" placeholder="Nome ou código do cliente" value="<?= $h($pesquisa) ?>">
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Buscar</button>
            <?php if ($pesquisa !== ''): ?><a class="btn btn-outline-secondary" href="agenda.php?menuop=clientes">Limpar</a><?php endif; ?>
        </div>
    </form>

<?php if (!$clientes): ?>
    <div class="empty-state">
        <i class="bi bi-people"></i>
        <strong><?= $pesquisa !== '' ? 'Nenhum cliente encontrado' : 'Nenhum cliente cadastrado' ?></strong>
        <?= $pesquisa !== '' ? 'Confira o nome digitado ou limpe a busca.' : 'Cadastre o primeiro cliente para poder criar reservas.' ?>
        <div class="mt-3"><a class="btn btn-primary btn-sm" href="agenda.php?menuop=cadastrocliente"><i class="bi bi-person-plus"></i> Novo cliente</a></div>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Cliente</th><th class="d-none d-md-table-cell">Contato</th><th class="d-none d-lg-table-cell">Tipo</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($clientes as $c):
                $id = (int)$c['id_pessoa'];
                $pj = $c['f_j'] == 1;
                $end = array_filter([
                    trim(($c['rua'] ?? '') . ($c['numero'] ? ', ' . $c['numero'] : '') . ($c['complemento'] ? ' (' . $c['complemento'] . ')' : '')),
                    trim(($c['bairro'] ?? '') . ($c['cidade'] ? ' · ' . $c['cidade'] : '') . ($c['uf'] ? '/' . $c['uf'] : '')),
                    !empty($c['cep']) ? 'CEP ' . $c['cep'] : '',
                ]);
            ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= $h($c['nome']) ?></div>
                        <div class="small text-muted tabular"><?= $h(formatarCpfCnpj($c['cpfcnpj'])) ?></div>
                    </td>
                    <td class="d-none d-md-table-cell">
                        <div class="tabular"><?= $h(formatarTelefone($c['telefone'])) ?></div>
                        <div class="small text-muted"><?= $h($c['email'] ?? '') ?></div>
                    </td>
                    <td class="d-none d-lg-table-cell"><span class="badge bg-secondary"><?= $pj ? 'Pessoa jurídica' : 'Pessoa física' ?></span></td>
                    <td class="table-actions">
                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#cli<?= $id ?>" aria-expanded="false" aria-controls="cli<?= $id ?>">
                            <i class="bi bi-chevron-down"></i> <span class="d-none d-md-inline">Detalhes</span>
                        </button>
                        <a class="btn btn-outline-secondary btn-sm btn-icon" href="agenda.php?menuop=editarcliente&idcli=<?= $id ?>" aria-label="Editar <?= $h($c['nome']) ?>"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="agenda.php?menuop=excluircliente" class="d-inline"><?= csrf_field() ?><input type="hidden" name="idcli" value="<?= $id ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm btn-icon" aria-label="Excluir <?= $h($c['nome']) ?>"
                               data-confirm="Excluir cliente?" data-confirm-text="<?= $h($c['nome']) ?> será removido da lista. Esta ação não pode ser desfeita." data-danger><i class="bi bi-trash3"></i></button></form>
                    </td>
                </tr>
                <tr class="collapse-row">
                    <td colspan="4">
                        <div id="cli<?= $id ?>" class="collapse">
                            <div class="detail-panel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <h6>Dados</h6>
                                        <dl>
                                            <dt>Nascimento</dt><dd><?= $h($c['data_nasc'] ?: '—') ?></dd>
                                            <dt><?= $pj ? 'Insc. Estadual' : 'RG' ?></dt><dd><?= $h($c['rgie'] ?: 'Não informado') ?></dd>
                                            <dt>Gênero</dt><dd><?= $h($generos[$c['genero']] ?? 'Não informado') ?></dd>
                                            <dt class="d-md-none">Telefone</dt><dd class="d-md-none"><?= $h(formatarTelefone($c['telefone'])) ?></dd>
                                            <dt class="d-md-none">E-mail</dt><dd class="d-md-none"><?= $h($c['email'] ?: '—') ?></dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Endereço</h6>
                                        <p class="mb-0"><?= $end ? implode('<br>', array_map($h, $end)) : 'Não cadastrado' ?></p>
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

    <?php if ($totalpagina > 1):
        $qs = fn($p) => http_build_query(['menuop' => 'clientes', 'pesquisa' => $pesquisa, 'pagina' => $p]); ?>
    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="text-muted small">Página <?= $pagina ?> de <?= $totalpagina ?></span>
        <nav aria-label="Paginação"><ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs($pagina - 1) ?>">Anterior</a></li>
            <?php for ($i = max(1, $pagina - 2); $i <= min($totalpagina, $pagina + 2); $i++): ?>
                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="?<?= $qs($i) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= $pagina >= $totalpagina ? 'disabled' : '' ?>"><a class="page-link" href="?<?= $qs($pagina + 1) ?>">Próxima</a></li>
        </ul></nav>
    </div>
    <?php endif; ?>
<?php endif; ?>
</div>
