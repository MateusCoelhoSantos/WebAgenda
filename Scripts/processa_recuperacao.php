<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once("conexao.php");
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

// Resposta sempre igual, exista o e-mail ou não (não revela quem tem conta).
function resposta_recuperacao(): void {
    $_SESSION['message'] = ['type' => 'info', 'text' => 'Se o e-mail estiver cadastrado, enviamos um link para redefinir a senha. Confira também o spam.'];
    header('Location: index.php?menuop=login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { resposta_recuperacao(); }

$email = trim($_POST['email'] ?? '');
$stmt = mysqli_prepare($conexao, "SELECT id_usuario FROM usuarios WHERE email = ? AND excluido <> 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
    $token = bin2hex(random_bytes(32));
    $expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $up = mysqli_prepare($conexao, "UPDATE usuarios SET reset_token = ?, token_expira_em = ? WHERE email = ?");
    mysqli_stmt_bind_param($up, 'sss', $token, $expira_em, $email);
    mysqli_stmt_execute($up);

    $cfg = wa_config()['mail'] ?? null;
    if (!$cfg) {
        error_log('WebAgenda: e-mail não configurado (config.local.php).');
        resposta_recuperacao();
    }
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $cfg['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['user'];
        $mail->Password   = $cfg['pass'];
        $mail->SMTPSecure = ((int)$cfg['port'] === 587) ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = (int)$cfg['port'];
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom($cfg['from'], $cfg['nome'] ?? 'WebAgenda');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de senha - WebAgenda';

        // Link montado a partir do endereço em que o sistema está rodando (local ou hospedagem).
        $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        $base   = ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $link   = $base . '/redefinir_senha.php?token=' . $token;
        $mail->Body    = "Você pediu para redefinir sua senha. O link vale por 1 hora:<br><a href=\"" . htmlspecialchars($link) . "\">Redefinir senha</a><br><br>Se não foi você, ignore este e-mail.";
        $mail->AltBody = "Redefina sua senha (vale por 1 hora): " . $link;
        $mail->send();
    } catch (Throwable $e) {
        error_log('WebAgenda: falha ao enviar e-mail de recuperação: ' . $e->getMessage());
    }
}
resposta_recuperacao();
