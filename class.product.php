<?php
require_once('lang.php');   // ระบบสลับภาษา TH / EN
require_once('seo.php');    // meta description + Open Graph

class product
{
    // การ์ดผลงาน 1 ใบ: รูป, ชื่อ, ลิงก์
    function card($img, $title, $link, $delay)
    {
        ?>
        <a class="proj-card" href="<?= $link ?>" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="proj-img"><img src="<?= $img ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy"></div>
            <div class="proj-body">
                <h4><?= $title ?></h4>
                <span class="proj-more"><?= t('view_detail') ?> &rarr;</span>
            </div>
        </a>
        <?php
    }

    function def()
    {
        ?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('menu_product') ?> | INTECH Solution</title>
    <?php seo_meta(t('menu_product') . ' | INTECH Solution', t('prod_sub')); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="apple-touch-icon" href="img/logo.png">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
</head>
<body class="page-light">
    <?php require_once('class.menu.php'); ?>

    <!-- ===== หัวหน้า ===== -->
    <header class="page-hero">
        <div class="home-wrap">
            <span class="eyebrow eyebrow-light">Product &amp; Service</span>
            <h1><?= t('prod_title') ?></h1>
            <p><?= t('prod_sub') ?></p>
            <nav class="cat-chips">
                <a href="#automation">Automation</a>
                <a href="#iot">IoT</a>
                <a href="#engineering">Engineering</a>
            </nav>
        </div>
    </header>

    <!-- ===== Automation ===== -->
    <section class="cat-section" id="automation">
        <div class="home-wrap cat-grid">
            <div class="cat-info" data-aos="fade-up">
                <span class="cat-no">01</span>
                <h2>Automation Systems</h2>
                <p><?= t('auto_text') ?></p>
            </div>
            <div class="proj-grid">
                <?php
                $this->card('img/ex.jpg',  t('card_auto'),   'class.auto.php',   0);
                $this->card('img/pe.jpg',  t('card_pell'),   'class.pell.php',   150);
                $this->card('img/pe2.jpg', t('card_pelmil'), 'class.pelmil.php', 300);
                ?>
            </div>
        </div>
    </section>

    <!-- ===== IoT ===== -->
    <section class="cat-section alt" id="iot">
        <div class="home-wrap cat-grid">
            <div class="cat-info" data-aos="fade-up">
                <span class="cat-no">02</span>
                <h2>IoT Solutions</h2>
                <p><?= t('iot_text') ?></p>
            </div>
            <!-- ยังไม่มีผลงาน: แสดงกล่องชวนติดต่อแทน (เพิ่มผลงานได้ด้วย $this->card(...) แบบหมวดอื่น) -->
            <div class="proj-grid">
                <div class="proj-cta" data-aos="fade-up">
                    <h4><?= t('iot_cta_head') ?></h4>
                    <p><?= t('iot_cta_text') ?></p>
                    <a href="index.php#contact" class="btn-main"><?= t('cta_contact') ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== Engineering ===== -->
    <section class="cat-section" id="engineering">
        <div class="home-wrap cat-grid">
            <div class="cat-info" data-aos="fade-up">
                <span class="cat-no">03</span>
                <h2>Engineering Services</h2>
                <p><?= t('eng_text') ?></p>
            </div>
            <div class="proj-grid">
                <?php
                $this->card('img/solar.jpg', t('card_solar'), 'class.solar.php', 0);
                $this->card('img/st.jpg',    t('card_steam'), 'class.steam.php', 150);
                $this->card('img/eng.png',   t('card_con'),   'class.con.php',   300);
                ?>
            </div>
        </div>
    </section>

    <footer class="footer">&copy; <?= date('Y') ?> <?= t('footer') ?></footer>

    <!-- แอนิเมชันตอนเลื่อนหน้าจอ (AOS) -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 80 });
    </script>
</body>
</html>
    <?php
    }
}
$product = new product();
$product->def();
?>
