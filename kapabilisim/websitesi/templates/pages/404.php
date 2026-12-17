<?php $en = Lang::is('en'); ?>
<section class="hero">
  <div class="wrap">
    <h1><?= $en ? 'Page not found' : 'Sayfa bulunamadı' ?></h1>
    <p class="hero-lead"><?= $en ? 'The page you are looking for may have moved or no longer exists.' : 'Aradığınız sayfa taşınmış veya kaldırılmış olabilir.' ?></p>
    <a class="btn btn-primary" href="<?= e(page_url('home')) ?>"><?= $en ? 'Back to home' : 'Ana sayfaya dön' ?></a>
  </div>
</section>
