<div class="page-header">
    <div>
        <h1>Calendário</h1>
        <p>Todas as reservas em um só lugar. Clique numa reserva para ver os detalhes.</p>
    </div>
    <div class="page-actions">
        <a href="agenda.php?menuop=cadastroagendamento" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo agendamento</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div id="calendario" aria-label="Calendário de reservas"></div>
    </div>
    <div class="card-footer cal-legend">
        <span><i style="background:var(--wa-primary)"></i>Ativo</span>
        <span><i style="background:var(--wa-neutral-soft);border:1px solid var(--wa-border)"></i>Finalizado</span>
    </div>
</div>

<div class="modal fade" id="modalReserva" tabindex="-1" aria-labelledby="modalReservaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="modalReservaTitulo">Reserva</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="detail-panel p-0 bg-transparent border-0">
                    <dl id="modalReservaDados"></dl>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
                <a href="#" class="btn btn-primary" id="modalReservaEditar"><i class="bi bi-pencil"></i> Editar</a>
            </div>
        </div>
    </div>
</div>

<script src="assets/vendor/fullcalendar/fullcalendar.min.js"></script>
<script src="assets/vendor/fullcalendar/pt-br.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var estreito = window.matchMedia('(max-width: 767px)').matches;
    var modalEl = document.getElementById('modalReserva');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var dados = document.getElementById('modalReservaDados');

    function linha(rotulo, valor) {
        var dt = document.createElement('dt'); dt.textContent = rotulo;
        var dd = document.createElement('dd'); dd.textContent = valor;
        dados.append(dt, dd);
    }

    var cal = new FullCalendar.Calendar(document.getElementById('calendario'), {
        locale: 'pt-br',
        initialView: estreito ? 'listMonth' : 'dayGridMonth',
        height: 'auto',
        firstDay: 0,
        nowIndicator: true,
        dayMaxEvents: 3,
        headerToolbar: { left: 'prev,next today', center: 'title', right: estreito ? 'listMonth,dayGridMonth' : 'dayGridMonth,timeGridWeek,listMonth' },
        buttonText: { today: 'Hoje', month: 'Mês', week: 'Semana', list: 'Lista' },
        events: 'api_eventos.php',
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            var p = info.event.extendedProps;
            dados.replaceChildren();
            linha('Cliente', p.cliente);
            linha('Quarto', p.quarto);
            linha('Entrada', p.entrada);
            linha('Saída', p.saida);
            linha('Pessoas', String(p.pessoas));
            linha('Valor', p.valor);
            linha('Situação', p.finalizado ? 'Finalizado' : 'Ativo');
            if (p.obs) linha('Observação', p.obs);
            document.getElementById('modalReservaEditar').href = p.editar;
            modal.show();
        },
        eventDidMount: function (arg) { arg.el.setAttribute('title', arg.event.title); }
    });
    cal.render();
});
</script>
