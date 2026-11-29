# WebAgenda

Sistema web de agendamento para hotéis, para gerenciar clientes, quartos e reservas.

## Funcionalidades

- Cadastro de usuários, login e recuperação de senha por e-mail
- Cadastro, edição e exclusão de clientes
- Cadastro, edição e exclusão de quartos, com imagens
- Cadastro, edição, finalização e exclusão de reservas
- Agenda de reservas
- Perfil do usuário com foto

## Tecnologias

- PHP com a extensão `mysqli`
- MySQL
- PHPMailer

## Estrutura

| Pasta | Conteúdo |
| --- | --- |
| `Scripts/` | Páginas e código da aplicação |
| `Banco de Dados/` | Scripts SQL |
| `Diagrama/` | Diagrama do projeto |
| `Imagens/` | Imagens usadas pelo sistema |

## Como executar

1. Instale um ambiente com PHP, MySQL e Composer.
2. Clone o repositório: `git clone https://github.com/MateusCoelhoSantos/WebAgenda.git`
3. Instale as dependências: `composer install`
4. Prepare o banco MySQL a partir de `Banco de Dados/bd_webagenda.sql`.
5. Ajuste a conexão em `Scripts/conexao.php`.
6. Para a recuperação de senha, configure suas próprias credenciais de e-mail. Não as salve no repositório.
7. Sirva o projeto pelo servidor PHP e abra `Scripts/index.php`.
