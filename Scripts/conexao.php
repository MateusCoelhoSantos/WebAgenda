<?php
// Fuso horário do sistema (datas de reserva, "hoje", painel). Ajuste se o seu negócio estiver em outro fuso.
date_default_timezone_set('America/Sao_Paulo');

require_once __DIR__ . '/includes/config.php';
$db = wa_config()['db'] ?? [];

// Padrão = ambiente local (Laragon/XAMPP). Em hospedagem, preencha config.local.php.
$servidor = $db['host'] ?? 'localhost';
$usuario  = $db['user'] ?? 'root';
$senha    = $db['pass'] ?? '';
$dbname   = $db['name'] ?? 'webagenda';

$conexao = mysqli_connect($servidor, $usuario, $senha, $dbname);
mysqli_set_charset($conexao, 'utf8mb4');
