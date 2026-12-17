<?php /* Tema tercihini sayfa çizilmeden uygular (yanıp sönmeyi önler). Tercih: localStorage 'kapa_theme' = light | dark | (yok = sistem) */ ?>
<script>
(function () {
  try {
    var t = localStorage.getItem('kapa_theme');
    if (t === 'light' || t === 'dark') {
      document.documentElement.setAttribute('data-theme', t);
      var m = document.querySelector('meta[name="color-scheme"]');
      if (m) { m.setAttribute('content', t === 'light' ? 'only light' : 'dark'); }
    }
  } catch (e) { /* depolama kapalıysa sistem teması */ }
})();
</script>
