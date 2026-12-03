<?php
// Reservas em JSON para o calendário (FullCalendar envia ?start=...&end=...).
if (session_status() === PHP_SESSION_NONE) { session_start(); }
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo '[]'; exit; }
include_once("conexao.php");

$ini = substr((string)($_GET['start'] ?? date('Y-m-01')), 0, 10);
$fim = substr((string)($_GET['end'] ?? date('Y-m-t')), 0, 10);
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ini) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fim)) { http_response_code(400); echo '[]'; exit; }

$sql = "SELECT r.id_reserva, r.horarioini, r.horariofin, r.finalizado, r.valor, r.quant_pessoas, r.obs,
               p.nome, p.telefone, q.num_quarto, q.nome_quarto
          FROM reservas r
          INNER JOIN pessoas p ON p.id_pessoa = r.id_pessoa
          INNER JOIN quartos q ON q.id_quarto = r.id_quarto
         WHERE r.excluido = 0 AND DATE(r.horariofin) >= ? AND DATE(r.horarioini) <= ?
         ORDER BY r.horarioini";
$st = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($st, 'ss', $ini, $fim);
mysqli_stmt_execute($st);

$eventos = [];
foreach (mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC) as $r) {
    $eventos[] = [
        'id'      => (int)$r['id_reserva'],
        'title'   => $r['num_quarto'] . ' · ' . $r['nome'],
        'start'   => date('Y-m-d\TH:i:s', strtotime($r['horarioini'])),
        'end'     => date('Y-m-d\TH:i:s', strtotime($r['horariofin'])),
        'classNames' => [$r['finalizado'] ? 'ev-fim' : 'ev-ativo'],
        'extendedProps' => [
            'cliente'   => $r['nome'],
            'quarto'    => $r['num_quarto'] . ' — ' . $r['nome_quarto'],
            'finalizado'=> (bool)$r['finalizado'],
            'valor'     => 'R$ ' . number_format((float)$r['valor'], 2, ',', '.'),
            'pessoas'   => (int)$r['quant_pessoas'],
            'obs'       => (string)$r['obs'],
            'entrada'   => date('d/m/Y H:i', strtotime($r['horarioini'])),
            'saida'     => date('d/m/Y H:i', strtotime($r['horariofin'])),
            'editar'    => 'agenda.php?menuop=editaragendamento&idreserva=' . (int)$r['id_reserva'],
        ],
    ];
}
echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
