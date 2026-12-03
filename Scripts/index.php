<?php
// Entrada pública: página inicial, login e cadastro. Cada página monta o próprio layout.
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once("conexao.php");

switch ($_GET['menuop'] ?? 'home') {
    case 'login':         include 'login.php'; break;
    case 'cadastro':      include 'cadusu.php'; break;
    case 'insereusuario': include 'insereusuario.php'; break;
    default:              include 'home.php'; break;
}
