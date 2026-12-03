<?php
// Copie este arquivo para "config.local.php" (na mesma pasta) e preencha.
// O config.local.php é ignorado pelo Git: senhas nunca devem ir para o GitHub.
return [
    // Banco de dados. Sem este arquivo, o sistema usa localhost / root / sem senha / webagenda (ambiente local).
    'db' => [
        'host'  => 'sqlXXX.infinityfree.com',     // "MySQL Host Name" em MySQL Databases
        'user'  => 'if0_XXXXXXXX',                // "MySQL User Name"
        'pass'  => 'SUA_SENHA',                   // senha da conta de hospedagem
        'name'  => 'if0_XXXXXXXX_webagenda',      // nome completo do banco criado no painel
    ],
    // Recuperação de senha por e-mail (opcional). Sem isto, o link não é enviado.
    'mail' => [
        'host'   => 'smtp.gmail.com',
        'port'   => 465,
        'user'   => 'seu-email@gmail.com',
        'pass'   => 'SENHA_DE_APP_DO_GOOGLE',     // senha de app, não a senha normal
        'from'   => 'seu-email@gmail.com',
        'nome'   => 'WebAgenda',
    ],
];
