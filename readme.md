# WebAgenda

Sistema web de gestão de reservas para hotéis e pousadas: clientes, quartos, agendamentos e um calendário com a ocupação. Começou como TCC e foi reformulado para poder ser oferecido a outros negócios.

## Funcionalidades

- **Painel inicial:** ocupação atual, chegadas e saídas do dia, valor das reservas do mês, próximas reservas e mapa de ocupação dos próximos 14 dias
- **Calendário de reservas** (mês, semana e lista), com os detalhes da reserva ao clicar
- **Agendamentos:** cadastro, edição, finalização e exclusão, com aviso de conflito de datas por quarto, busca por cliente ou quarto, filtro por período e situação, e paginação
- **Clientes:** cadastro com endereço, edição, exclusão e busca
- **Quartos:** cards com foto, diária, capacidade e comodidades, com galeria de imagens por quarto
- **Contas:** cadastro de usuários, login, perfil com foto e recuperação de senha por e-mail
- **Tema claro e escuro** e layout adaptado para celular e computador

## Tecnologias

- PHP (`mysqli`, consultas preparadas) e MySQL
- PHPMailer, via Composer, para o e-mail de recuperação
- Bootstrap 5.3, Bootstrap Icons, FullCalendar e SweetAlert2, em arquivos locais (`Scripts/assets/vendor`). O sistema não depende de CDN

## Segurança

- Senhas guardadas com `password_hash`, com renovação do ID de sessão no login
- Excluir, finalizar e demais ações que alteram dados usam `POST` com token CSRF e confirmação na tela
- Recuperação de senha com link de uso único, que vale por 1 hora, e resposta igual exista o e-mail ou não
- Senhas de banco e de e-mail ficam em `Scripts/config.local.php`, que não vai para o Git
- Mensagens exibidas ao usuário são escapadas

## Estrutura

| Pasta | Conteúdo |
| --- | --- |
| `Scripts/` | Páginas e código da aplicação |
| `Scripts/includes/` | Layout compartilhado (menu, cabeçalho, scripts), configuração e proteção CSRF |
| `Scripts/assets/` | Bibliotecas locais e `app.js` |
| `Scripts/css/` | Sistema de design (`estilo-padrao.css`) |
| `Banco de Dados/` | Scripts SQL |
| `Diagrama/` | Diagrama do projeto |
| `Imagens/` | Imagens usadas pelo sistema |

## Como executar localmente

1. Instale um ambiente com PHP 8+, MySQL e Composer (por exemplo, o Laragon).
2. Clone o repositório: `git clone https://github.com/MateusCoelhoSantos/WebAgenda.git`
3. Instale as dependências: `composer install` (só necessário se a pasta `vendor` não vier).
4. Importe `Banco de Dados/bd_webagenda.sql`. Ele cria o banco `webagenda`, com dados de exemplo.
5. A conexão padrão é `localhost`, usuário `root`, sem senha. Para mudar, use `Scripts/config.local.php` (veja o exemplo abaixo).
6. Abra `Scripts/index.php` pelo servidor e use "Criar conta" ou um usuário existente.

## Publicar em hospedagem (ex.: InfinityFree)

1. Crie o banco pelo painel da hospedagem e importe `Banco de Dados/bd_webagenda_hospedagem.sql`. É só a estrutura, sem dados e sem o comando que cria o banco.
2. Copie `Scripts/config.local.exemplo.php` para `Scripts/config.local.php` e preencha o banco e, se quiser a recuperação de senha, o e-mail. Use uma senha de app, nunca a senha normal da conta.
3. Envie o conteúdo do projeto (`Scripts`, `Imagens`, `vendor`, `index.php`) para a pasta pública (`htdocs`).
4. Abra `seu-endereco/Scripts/index.php` e crie o primeiro usuário em "Criar conta".
5. Peça o certificado SSL no painel para usar HTTPS.

Contas gratuitas costumam limitar o envio de e-mail pelo servidor. Se o link de recuperação não chegar, o restante do sistema funciona normalmente.

## Próximos passos

- Proteger também o login, o cadastro e a recuperação de senha com token CSRF e limite de tentativas
- Relatórios e exportação de reservas
- Permissões por tipo de usuário
