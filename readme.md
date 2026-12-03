# WebAgenda

Sistema web de agendamento para hotéis, para gerenciar clientes, quartos e reservas.

## Funcionalidades

- Cadastro de usuários, login e recuperação de senha por e-mail
- Cadastro, edição e exclusão de clientes
- Cadastro, edição e exclusão de quartos, com imagens
- Cadastro, edição, finalização e exclusão de reservas
- Painel inicial com ocupação, chegadas do dia e próximas reservas
- Calendário de reservas (mês, semana e lista) com detalhes ao clicar
- Quartos em cards com foto, diária e comodidades
- Tema claro e escuro, com layout responsivo (celular e desktop)
- Perfil do usuário com foto

## Tecnologias

- PHP com a extensão `mysqli`
- MySQL
- PHPMailer
- Bootstrap 5.3, Bootstrap Icons, FullCalendar e SweetAlert2 (arquivos locais em `Scripts/assets/vendor`, funciona sem internet)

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

## Publicar em hospedagem (ex.: InfinityFree)

1. Crie o banco pelo painel da hospedagem e importe `Banco de Dados/bd_webagenda_hospedagem.sql` (só estrutura, sem dados).
2. Copie `Scripts/config.local.exemplo.php` para `Scripts/config.local.php` e preencha banco e, se quiser, e-mail. Esse arquivo é ignorado pelo Git.
3. Envie todo o conteúdo do projeto (`Scripts`, `Imagens`, `vendor`, `index.php`...) para a pasta pública (`htdocs`).
4. Abra o endereço do site e use "Criar conta" para cadastrar o primeiro usuário.
