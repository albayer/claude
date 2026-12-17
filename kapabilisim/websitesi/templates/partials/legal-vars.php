<?php
// Yasal metinlerde kullanılan şirket bilgileri (Admin > Ayarlar)
$legalName = Settings::get('legal_name') ?: 'KAPA Bilişim';
$legalAddr = Settings::get('legal_address') ?: Settings::get(Lang::is('en') ? 'site_address_en' : 'site_address_tr');
$legalMail = Settings::get('site_email');
