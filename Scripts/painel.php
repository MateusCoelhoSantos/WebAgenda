<?php
// Painel inicial: números do dia, próximas movimentações e mapa de ocupação (14 dias).
include_once("conexao.php");
include_once("funcoes.php");

function wa_um(mysqli $c, string $sql, string $types = '', array $p = []) {
    $st = mysqli_prepare($c, $sql);
    if ($types !== '') { mysqli_stmt_bind_param($st, $types, ...$p); }
    mysqli_stmt_execute($st);
    return mysqli_fetch_row(mysqli_stmt_get_result($st))[0] ?? 0;
}
function wa_todos(mysqli $c, string $sql, string $types = '', array $p = []): array {
    $st = mysqli_prepare($c, $sql);
    if ($types !== '') { mysqli_stmt_bind_param($st, $types, ...$p); }
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}

$agora   = date('Y-m-d H:i:s');
$hoje    = date('Y-m-d');
$mes_ini = date('Y-m-01');
$mes_fim = date('Y-m-t');

$total_quartos  = (int) wa_um($conexao, "SELECT COUNT(*) FROM quartos WHERE excluido = 0");
$ocupados_agora = (int) wa_um($conexao, "SELECT COUNT(DISTINCT id_quarto) FROM reservas WHERE excluido = 0 AND finalizado = 0 AND horarioini <= ? AND horariofin >= ?", 'ss', [$agora, $agora]);
$chegadas_hoje  = (int) wa_um($conexao, "SELECT COUNT(*) FROM reservas WHERE excluido = 0 AND finalizado = 0 AND DATE(horarioini) = ?", 's', [$hoje]);
$saidas_hoje    = (int) wa_um($conexao, "SELECT COUNT(*) FROM reservas WHERE excluido = 0 AND DATE(horariofin) = ?", 's', [$hoje]);
$receita_mes    = (float) wa_um($conexao, "SELECT COALESCE(SUM(valor),0) FROM reservas WHERE excluido = 0 AND DATE(horarioini) BETWEEN ? AND ?", 'ss', [$mes_ini, $mes_fim]);
$total_clientes = (int) wa_um($conexao, "SELECT COUNT(*) FROM pessoas WHERE excluido = 0 AND tipopessoa = 1");
$ocupacao_pct   = $total_quartos > 0 ? (int) round($ocupados_agora / $total_quartos * 100) : 0;

$proximas = wa_todos($conexao,
    "SELECT r.id_reserva, r.horarioini, r.horariofin, r.finalizado, p.nome, q.num_quarto
       FROM reservas r
       INNER JOIN pessoas p ON p.id_pessoa = r.id_pessoa
       INNER JOIN quartos q ON q.id_quarto = r.id_quarto
      WHERE r.excluido = 0 AND r.finalizado = 0 AND r.horariofin >= ?
      ORDER BY r.horarioini ASC LIMIT 6", 's', [$agora]);

// Mapa de ocupação
$dias = [];
for ($i = 0; $i < 14; $i++) { $dias[] = date('Y-m-d', strtotime("$hoje +$i day")); }
$quartos = wa_todos($conexao, "SELECT id_quarto, num_quarto, nome_quarto FROM quartos WHERE excluido = 0 ORDER BY num_quarto");
$ocup = [];
foreach (wa_todos($conexao,
    "SELECT id_quarto, DATE(horarioini) AS ini, DATE(horariofin) AS fim, finalizado
       FROM reservas WHERE excluido = 0 AND DATE(horariofin) >= ? AND DATE(horarioini) <= ?",
    'ss', [$dias[0], $dias[13]]) as $r) {
    foreach ($dias as $d) {
        if ($d >= $r['ini'] && $d <= $r['fim']) { $ocup[$r['id_quarto']][$d] = $r['finalizado'] ? 'done' : 'on'; }
    }
}
$meses = ['jan','fev','mar','abr','mai','jun','jul','ago','set','out','nov','dez'];
$dow   = ['dom','seg','ter','qua','qui','sex','sáb'];
$h = (int) date('G');
$saudacao = $h < 12 ? 'Bom dia' : ($h < 18 ? 'Boa tarde' : 'Boa noite');
$primeiro_nome = explode(' ', trim($_SESSION['user_name'] ?? ''))[0] ?: 'por aqui';
?>
<div class="page-header">
    <div>
        <h1><?= $saudacao ?>, <?= htmlspecialchars($primeiro_nome) ?></h1>
        <p><?= $dow[(int)date('w')] ?>, <?= date('d') ?> de <?= $meses[(int)date('n') - 1] ?> · veja como está a hospedagem hoje.</p>
    </div>
    <div class="page-actions">
        <a href="agenda.php?menuop=calendario" class="btn btn-outline-secondary"><i class="bi bi-calendar3"></i> Calendário</a>
        <a href="agenda.php?menuop=cadastroagendamento" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo agendamento</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card stat-card">
        <div class="stat-label"><span class="stat-icon"><i class="bi bi-door-closed"></i></span> Ocupação agora</div>
        <div class="stat-value"><?= $ocupados_agora ?><span class="text-muted fs-6 fw-normal"> / <?= $total_quartos ?></span></div>
        <div class="stat-hint"><?= $ocupacao_pct ?>% dos quartos</div>
    </div></div>
    <div class="col-6 col-xl-3"><div class="card stat-card">
        <div class="stat-label"><span class="stat-icon"><i class="bi bi-box-arrow-in-right"></i></span> Chegadas hoje</div>
        <div class="stat-value"><?= $chegadas_hoje ?></div>
        <div class="stat-hint"><?= $saidas_hoje ?> <?= $saidas_hoje === 1 ? 'saída' : 'saídas' ?> previstas</div>
    </div></div>
    <div class="col-6 col-xl-3"><div class="card stat-card">
        <div class="stat-label"><span class="stat-icon"><i class="bi bi-cash-stack"></i></span> Reservas do mês</div>
        <div class="stat-value tabular">R$ <?= number_format($receita_mes, 0, ',', '.') ?></div>
        <div class="stat-hint">início em <?= $meses[(int)date('n') - 1] ?></div>
    </div></div>
    <div class="col-6 col-xl-3"><div class="card stat-card">
        <div class="stat-label"><span class="stat-icon"><i class="bi bi-people"></i></span> Clientes</div>
        <div class="stat-value"><?= $total_clientes ?></div>
        <div class="stat-hint">cadastrados</div>
    </div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Ocupação nos próximos 14 dias</h2>
                <a class="small" href="agenda.php?menuop=calendario">Ver calendário</a>
            </div>
            <div class="card-body overflow-auto">
                <?php if (!$quartos): ?>
                    <div class="empty-state"><i class="bi bi-door-open"></i><strong>Nenhum quarto cadastrado</strong>Cadastre os quartos para acompanhar a ocupação.</div>
                <?php else: ?>
                <div class="occ-grid" role="table" aria-label="Mapa de ocupação por quarto">
                    <div></div>
                    <?php foreach ($dias as $d): ?>
                        <div class="occ-head <?= $d === $hoje ? 'today' : '' ?>"><?= date('j', strtotime($d)) ?></div>
                    <?php endforeach; ?>
                    <?php foreach ($quartos as $q): ?>
                        <div class="occ-room" title="<?= htmlspecialchars($q['nome_quarto']) ?>">Quarto <?= htmlspecialchars($q['num_quarto']) ?></div>
                        <?php foreach ($dias as $d): $st = $ocup[$q['id_quarto']][$d] ?? ''; ?>
                            <div class="occ-cell <?= $st ? 'busy' : '' ?> <?= $st === 'done' ? 'done' : '' ?> <?= $d === $hoje ? 'today' : '' ?>"
                                 title="<?= date('d/m', strtotime($d)) ?> · <?= $st ? ($st === 'done' ? 'finalizado' : 'ocupado') : 'livre' ?>"></div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
                <div class="cal-legend mt-3">
                    <span><i style="background:var(--wa-neutral-soft)"></i>Livre</span>
                    <span><i style="background:var(--wa-primary)"></i>Ocupado</span>
                    <span><i style="background:color-mix(in srgb,var(--wa-primary),var(--wa-surface) 55%)"></i>Finalizado</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Próximas reservas</h2>
                <a class="small" href="agenda.php?menuop=agendamento">Ver todas</a>
            </div>
            <?php if (!$proximas): ?>
                <div class="empty-state"><i class="bi bi-calendar-plus"></i><strong>Nada agendado</strong>As próximas reservas aparecem aqui.<div class="mt-3"><a class="btn btn-primary btn-sm" href="agenda.php?menuop=cadastroagendamento">Criar agendamento</a></div></div>
            <?php else: ?>
            <ul class="list-clean">
                <?php foreach ($proximas as $r): $t = strtotime($r['horarioini']); ?>
                <li>
                    <div class="date-chip"><b><?= date('d', $t) ?></b><small><?= $meses[(int)date('n', $t) - 1] ?></small></div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold text-truncate"><?= htmlspecialchars($r['nome']) ?></div>
                        <div class="small text-muted">Quarto <?= htmlspecialchars($r['num_quarto']) ?> · <?= date('H:i', $t) ?> → <?= date('d/m H:i', strtotime($r['horariofin'])) ?></div>
                    </div>
                    <a class="btn btn-outline-secondary btn-icon btn-sm" href="agenda.php?menuop=editaragendamento&idreserva=<?= (int)$r['id_reserva'] ?>" aria-label="Editar reserva de <?= htmlspecialchars($r['nome']) ?>"><i class="bi bi-pencil"></i></a>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
