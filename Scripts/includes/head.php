<?php
/**
 * <head> compartilhado. Defina $titulo_pagina antes de incluir.
 * O tema é aplicado antes da pintura para evitar "flash" claro no modo escuro.
 */
$titulo_pagina = $titulo_pagina ?? 'WebAgenda';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo_pagina) ?> · WebAgenda</title>
    <script>
        try {
            var t = localStorage.getItem('wa-tema');
            if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        } catch (e) {}
    </script>
    <link rel="icon" href="../Imagens/LogoWebAgenda.png">
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo-padrao.css">
</head>
