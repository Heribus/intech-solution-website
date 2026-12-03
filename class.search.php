<?php
require_once('search_index.php');

$q       = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 100, 'UTF-8'));
$tokens  = search_tokens($q);
$results = $tokens ? site_search($q) : array();
$didyou  = ($tokens && !$results) ? search_did_you_mean($q) : '';

// ไฮไลต์คำที่ค้นหาในข้อความ (escape ก่อน แล้วค่อยครอบ <mark> รอบเดียวเพื่อไม่ให้ซ้อนกัน)
function sr_hl($text, $tokens)
{
    $out = htmlspecialchars(strip_tags($text), ENT_QUOTES, 'UTF-8');
    if (!$tokens) { return $out; }
    usort($tokens, function ($a, $b) { return mb_strlen($b) - mb_strlen($a); });
    $parts = array();
    foreach ($tokens as $tk) { $parts[] = preg_quote(htmlspecialchars($tk, ENT_QUOTES, 'UTF-8'), '/'); }
    return preg_replace('/(' . implode('|', $parts) . ')/iu', '<mark>$1</mark>', $out);
}
?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('search_label') ?><?= $q !== '' ? ': ' . htmlspecialchars($q) : '' ?> | INTECH Solution</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="apple-touch-icon" href="img/logo.png">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="page-light">
    <?php require_once('class.menu.php'); ?>

    <header class="page-hero">
        <div class="home-wrap">
            <span class="eyebrow eyebrow-light sr-eyebrow"><?= t('search_label') ?></span>
            <h1><?= $q !== '' ? htmlspecialchars($q) : t('search_enter') ?></h1>
            <form class="sr-form" action="class.search.php" method="get" role="search">
                <input type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="<?= htmlspecialchars(t('search_ph')) ?>" autocomplete="off" aria-label="<?= t('search_label') ?>">
                <button type="submit" class="btn-main"><?= t('search_label') ?></button>
            </form>
        </div>
    </header>

    <section class="sr-section">
        <div class="home-wrap">
            <?php if ($tokens && $results) { ?>
                <p class="sr-count"><?= sprintf(t('search_found'), count($results)) ?> “<span class="sr-q"><?= htmlspecialchars($q) ?></span>”</p>
                <div class="sr-list">
                    <?php foreach ($results as $r) {
                        $ext = (strpos($r['link'], 'http') === 0); ?>
                        <a class="sr-item" href="<?= htmlspecialchars($r['link']) ?>"<?= $ext ? ' target="_blank" rel="noopener"' : '' ?>>
                            <?php if ($r['img'] !== '') { ?>
                                <span class="sr-thumb"><img src="<?= $r['img'] ?>" alt="" loading="lazy"></span>
                            <?php } ?>
                            <span class="sr-body">
                                <span class="sr-type sr-<?= $r['type'] ?>"><?= search_type_label($r['type']) ?></span>
                                <strong><?= sr_hl($r['title'], $tokens) ?></strong>
                                <span class="sr-desc"><?= sr_hl($r['desc'], $tokens) ?></span>
                            </span>
                        </a>
                    <?php } ?>
                </div>
            <?php } elseif ($tokens) { ?>
                <p class="sr-count"><?= t('search_none') ?> “<span class="sr-q"><?= htmlspecialchars($q) ?></span>”</p>
                <?php if ($didyou !== '') { ?>
                    <p class="sr-didyou"><?= t('search_didyou') ?> <a href="class.search.php?q=<?= urlencode($didyou) ?>"><?= htmlspecialchars($didyou) ?></a> ?</p>
                <?php } ?>
                <p class="sr-hint"><?= t('search_hint') ?></p>
            <?php } ?>
        </div>
    </section>

    <footer class="footer">&copy; <?= date('Y') ?> <?= t('footer') ?></footer>
</body>
</html>
