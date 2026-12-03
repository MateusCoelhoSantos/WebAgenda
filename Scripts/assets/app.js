/* WebAgenda — comportamento compartilhado */
(function () {
  'use strict';
  var root = document.documentElement;

  /* ---------- Tema claro/escuro ---------- */
  function temaAtual() { return root.getAttribute('data-bs-theme') || 'light'; }
  function pintarToggle() {
    var escuro = temaAtual() === 'dark';
    document.querySelectorAll('[data-theme-label]').forEach(function (e) { e.textContent = escuro ? 'Tema claro' : 'Tema escuro'; });
    document.querySelectorAll('[data-theme-icon]').forEach(function (e) { e.className = 'bi ' + (escuro ? 'bi-sun' : 'bi-moon-stars'); });
  }
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-theme-toggle]');
    if (!b) return;
    var novo = temaAtual() === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', novo);
    try { localStorage.setItem('wa-tema', novo); } catch (e) {}
    pintarToggle();
    document.dispatchEvent(new CustomEvent('wa:tema', { detail: novo }));
  });
  pintarToggle();

  /* ---------- Alertas (SweetAlert2) no tema atual ---------- */
  function css(v) { return getComputedStyle(root).getPropertyValue(v).trim(); }
  function base() {
    return { background: css('--wa-surface'), color: css('--wa-text'), confirmButtonColor: css('--wa-primary'), cancelButtonColor: css('--wa-muted'), customClass: { popup: 'border' } };
  }
  window.WA = {
    toast: function (tipo, texto) {
      if (!window.Swal) return;
      Swal.fire(Object.assign(base(), { toast: true, position: 'top-end', icon: tipo, title: texto, showConfirmButton: false, timer: 3500, timerProgressBar: true }));
    },
    confirmar: function (opts) {
      return Swal.fire(Object.assign(base(), {
        title: opts.titulo, text: opts.texto, icon: opts.icone || 'question', showCancelButton: true,
        confirmButtonText: opts.confirmar || 'Confirmar', cancelButtonText: 'Cancelar', reverseButtons: true, focusCancel: !!opts.perigo,
        confirmButtonColor: opts.perigo ? css('--wa-danger') : css('--wa-primary')
      }));
    }
  };

  /* Elementos com data-confirm pedem confirmação antes de agir.
     Botão de formulário:  <button type="submit" data-confirm="Excluir?" data-confirm-text="..." data-danger>
     Link:                 <a href="..." data-confirm="...">                                              */
  document.addEventListener('click', function (ev) {
    var el = ev.target.closest('[data-confirm]');
    if (!el) return;
    ev.preventDefault();
    var perigo = el.hasAttribute('data-danger');
    WA.confirmar({
      titulo: el.dataset.confirm, texto: el.dataset.confirmText || '', perigo: perigo,
      icone: perigo ? 'warning' : 'question', confirmar: el.dataset.confirmLabel || (perigo ? 'Sim, excluir' : 'Confirmar')
    }).then(function (r) {
      if (!r.isConfirmed) return;
      if (el.form) el.form.submit(); else if (el.href) window.location.href = el.href;
    });
  });

  /* ---------- Mostrar/ocultar senha ---------- */
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-toggle-password]');
    if (!b) return;
    var input = document.getElementById(b.dataset.togglePassword);
    if (!input) return;
    var mostrar = input.type === 'password';
    input.type = mostrar ? 'text' : 'password';
    b.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
    b.querySelector('i').className = 'bi ' + (mostrar ? 'bi-eye-slash' : 'bi-eye');
  });
})();
