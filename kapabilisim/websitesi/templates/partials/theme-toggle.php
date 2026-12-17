<?php /** Tema düğmesi: Sistem → Açık → Koyu döngüsü. @var string $class */
$en = Lang::is('en') && !str_starts_with(Router::currentPath(), '/admin');
$labels = $en ? ['system' => 'Theme: system', 'light' => 'Theme: light', 'dark' => 'Theme: dark']
              : ['system' => 'Tema: sistem', 'light' => 'Tema: açık', 'dark' => 'Tema: koyu'];
?>
<button type="button" class="theme-toggle <?= e($class ?? '') ?>" data-theme-toggle data-labels='<?= e(json_encode($labels, JSON_UNESCAPED_UNICODE)) ?>' aria-label="<?= e($labels['system']) ?>" title="<?= e($labels['system']) ?>">
  <svg class="ti ti-system" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
  <svg class="ti ti-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
  <svg class="ti ti-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
  <span class="theme-toggle-text"></span>
</button>
