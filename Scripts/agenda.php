<?php
// Buffer de saída: as páginas de ação (inserir, excluir, atualizar...) redirecionam com header()
// depois de o layout já ter começado a ser escrito. Com o buffer isso funciona em qualquer php.ini.
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("conexao.php");
include_once("includes/csrf.php");

// --- Login (formulário enviado de login.php) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['senha'])) {
    $sql = "SELECT id_usuario, nome, senha, foto_perfil FROM usuarios WHERE email = ? AND excluido = 0";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 's', $_POST['email']);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($_POST['senha'], $user['senha'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id_usuario'];
        $_SESSION['user_name']  = $user['nome'];
        $_SESSION['user_photo'] = $user['foto_perfil'];
        header("Location: agenda.php?menuop=home");
        exit();
    }
    $_SESSION['message'] = ['type' => 'error', 'text' => 'E-mail ou senha inválidos.'];
    header("Location: index.php?menuop=login");
    exit();
}

// --- Proteção de página ---
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?menuop=login");
    exit();
}

// rota => [arquivo, título]. Rotas sem título são ações (processam e redirecionam).
$rotas = [
    'home'                 => ['painel.php', 'Painel'],
    'calendario'           => ['calendario.php', 'Calendário'],
    'agendamento'          => ['agendamento.php', 'Agendamentos'],
    'cadastroagendamento'  => ['cadastroagendamento.php', 'Novo agendamento'],
    'editaragendamento'    => ['editaragendamento.php', 'Editar agendamento'],
    'insereagendamento'    => ['insereagendamento.php', null],
    'atualizaragendamento' => ['atualizaragendamento.php', null],
    'excluiragendamento'   => ['excluiragendamento.php', null],
    'finalizaragendamento' => ['finalizar_agendamento.php', null],
    'clientes'             => ['clientes.php', 'Clientes'],
    'cadastrocliente'      => ['cadastrocliente.php', 'Novo cliente'],
    'editarcliente'        => ['editarcliente.php', 'Editar cliente'],
    'inserecliente'        => ['inserecliente.php', null],
    'atualizarcliente'     => ['atualizarcliente.php', null],
    'excluircliente'       => ['excluircliente.php', null],
    'quartos'              => ['quartos.php', 'Quartos'],
    'cadastroquarto'       => ['cadastroquarto.php', 'Novo quarto'],
    'editarquarto'         => ['editarquarto.php', 'Editar quarto'],
    'inserequarto'         => ['inserequarto.php', null],
    'atualizarquarto'      => ['atualizarquarto.php', null],
    'excluirquarto'        => ['excluirquarto.php', null],
    'adicionar_imagem_quarto' => ['adicionar_imagem_quarto.php', null],
    'remover_imagem_quarto'   => ['remover_imagem_quarto.php', null],
    'perfil'               => ['perfil.php', 'Meu perfil'],
];
$menuop = $_GET['menuop'] ?? 'home';
if (!isset($rotas[$menuop])) { $menuop = 'home'; }
[$arquivo, $titulo_pagina] = $rotas[$menuop];
$titulo_pagina = $titulo_pagina ?? 'WebAgenda';

include 'includes/head.php';
?>
<body>
<div class="app-shell">
    <?php include 'includes/sidebar.php'; ?>
    <div class="app-main">
        <main id="conteudo" class="app-content" tabindex="-1">
            <?php include $arquivo; ?>
        </main>
    </div>
</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>
