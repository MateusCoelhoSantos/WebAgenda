<?php
/** Scripts compartilhados + mensagem flash (toast). Inclua antes de </body>. */
?>
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
<script src="assets/app.js"></script>
<?php if (!empty($_SESSION['message'])): $m = $_SESSION['message']; unset($_SESSION['message']); ?>
<script>
    WA.toast(<?= json_encode(in_array($m['type'] ?? '', ['success','error','warning','info']) ? $m['type'] : 'info') ?>,
             <?= json_encode((string)($m['text'] ?? ''), JSON_HEX_TAG | JSON_HEX_AMP) ?>);
</script>
<?php endif; ?>
