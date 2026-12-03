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

  /* Links com data-confirm pedem confirmação antes de navegar:
     <a href="..." data-confirm="Excluir?" data-confirm-text="..." data-danger> */
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('a[data-confirm]');
    if (!a) return;
    ev.preventDefault();
    WA.confirmar({
      titulo: a.dataset.confirm, texto: a.dataset.confirmText || '', perigo: a.hasAttribute('data-danger'),
      icone: a.hasAttribute('data-danger') ? 'warning' : 'question', confirmar: a.dataset.confirmLabel || (a.hasAttribute('data-danger') ? 'Sim, excluir' : 'Confirmar')
    }).then(function (r) { if (r.isConfirmed) window.location.href = a.href; });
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
