<?php
/**
 * Takip kodları admin panelinden girilir. Kodlar, ziyaretçi çerez onayı verene kadar YÜKLENMEZ (KVKK).
 * Yükleme işini assets/js/site.js yapar. Çerez bandı kapalıysa kodlar hemen yüklenir.
 */
$tracking = array_filter([
    'ga4'   => Settings::get('ga4_id'),
    'gtm'   => Settings::get('gtm_id'),
    'pixel' => Settings::get('meta_pixel_id'),
]);
if (!$tracking || Auth::check()) {
    return; // admin oturumu açıkken kendi ziyaretlerinizi saymayın
}
$tracking['needsConsent'] = Settings::get('cookie_banner', '1') === '1';
?>
<script>window.KAPA_TRACKING = <?= json_encode($tracking, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
