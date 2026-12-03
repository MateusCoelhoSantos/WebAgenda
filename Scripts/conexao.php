<?php
// Fuso horário do sistema (datas de reserva, "hoje", painel). Ajuste se o seu negócio estiver em outro fuso.
date_default_timezone_set('America/Sao_Paulo');

$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "webagenda";

$conexao = mysqli_connect($servidor, $usuario, $senha, $dbname);

if (!$conexao) {
die("Erro ao realizar conexão com banco de dados: " . mysqli_connect_error());
}
?>