<?php
/**
 * Configuração local (banco e e-mail). Lida de Scripts/config.local.php, que NÃO vai para o GitHub.
 * Copie config.local.exemplo.php para config.local.php e preencha com os dados da sua hospedagem.
 */
function wa_config(): array {
    static $cfg = null;
    if ($cfg === null) {
        $arquivo = __DIR__ . '/../config.local.php';
        $cfg = is_file($arquivo) ? (array) require $arquivo : [];
    }
    return $cfg;
}
