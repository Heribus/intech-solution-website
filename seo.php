<?php
// =====================================================
//  seo.php — meta description + Open Graph (ให้แชร์ลิงก์ใน LINE / Facebook แล้วมีชื่อ รูป คำอธิบาย)
//  วิธีใช้ใน <head> :  seo_meta('ชื่อหน้า', 'คำอธิบายสั้นๆ', 'img/รูป.jpg');
// =====================================================
require_once('lang.php');

function seo_meta($title, $desc, $image = 'img/logo.png')
{
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $base   = ($https ? 'https://' : 'http://') . $host . $dir . '/';
    $url    = $base . basename($_SERVER['SCRIPT_NAME']);
    $locale = lang() == 'th' ? 'th_TH' : 'en_US';

    $e = function ($s) { return htmlspecialchars(strip_tags($s), ENT_QUOTES, 'UTF-8'); };
    ?>
    <meta name="description" content="<?= $e($desc) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="INTECH Solution">
    <meta property="og:locale" content="<?= $locale ?>">
    <meta property="og:title" content="<?= $e($title) ?>">
    <meta property="og:description" content="<?= $e($desc) ?>">
    <meta property="og:url" content="<?= $e($url) ?>">
    <meta property="og:image" content="<?= $e($base . $image) ?>">
    <meta name="twitter:card" content="summary">
    <?php
}
