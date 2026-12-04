# WebAgenda

Sistema web de gestão de reservas para hotéis e pousadas: clientes, quartos, agendamentos e um calendário com a ocupação. Começou como TCC e foi reformulado para poder ser oferecido a outros negócios.

## Telas

As imagens abaixo usam dados fictícios.

### Painel

A tela inicial mostra a ocupação do momento, as chegadas do dia, o valor das reservas do mês e as próximas reservas. O mapa de ocupação mostra, por quarto, quais dias dos próximos 14 estão livres.

![Painel inicial](docs/telas/painel.jpg)

### Calendário

Todas as reservas no mês, na semana ou em lista. Clicar numa reserva abre os detalhes e o atalho para editar.

![Calendário de reservas](docs/telas/calendario.jpg)

### Agendamentos

Lista com busca por cliente ou quarto, filtro por período e situação, e os dados completos da reserva, do cliente e do quarto num painel que se abre na própria linha.

![Lista de agendamentos](docs/telas/agendamentos.jpg)

### Quartos

Cada quarto aparece num card com foto, diária, capacidade e comodidades.

![Quartos em cards](docs/telas/quartos.jpg)

### Tema escuro e celular

O tema escuro pode ser ligado no menu, e o layout se adapta a telas pequenas.

<p>
  <img src="docs/telas/painel-escuro.jpg" alt="Painel no tema escuro" width="62%">
  <img src="docs/telas/painel-celular.jpg" alt="Painel no celular" width="24%">
</p>

## Funcionalidades

- Painel inicial: ocupação atual, chegadas e saídas do dia, valor das reservas do mês, próximas reservas e mapa de ocupação dos próximos 14 dias
- Calendário de reservas (mês, semana e lista), com os detalhes da reserva ao clicar
- Agendamentos: cadastro, edição, finalização e exclusão, com aviso de conflito de datas por quarto, busca por cliente ou quarto, filtro por período e situação, e paginação
- Clientes: cadastro com endereço, edição, exclusão e busca
- Quartos: cards com foto, diária, capacidade e comodidades, com galeria de imagens por quarto
- Contas: cadastro de usuários, login, perfil com foto e recuperação de senha por e-mail
- Tema claro e escuro e layout adaptado para celular e computador

## Tecnologias

- PHP (`mysqli`, consultas preparadas) e MySQL
- PHPMailer, via Composer, para o e-mail de recuperação
- Bootstrap 5.3, Bootstrap Icons, FullCalendar e SweetAlert2, em arquivos locais (`Scripts/assets/vendor`). O sistema não depende de CDN

## Segurança

- Senhas guardadas com `password_hash`, com renovação do ID de sessão no login
- Excluir, finalizar e demais ações que alteram dados usam `POST` com token CSRF e confirmação na tela
- Recuperação de senha com link de uso único, que vale por 1 hora, e resposta igual exista o e-mail ou não
- Senhas de banco e de e-mail ficam em `Scripts/config.local.php`, que não vai para o Git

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
