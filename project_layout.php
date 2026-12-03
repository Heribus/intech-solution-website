<?php
// =====================================================
//  project_layout.php — แม่แบบหน้ารายละเอียดผลงาน (ใช้ร่วมกันทุกหน้า)
//  วิธีใช้: ในไฟล์ class.xxx.php เรียก project_page(array(...ข้อมูลผลงาน...));
// =====================================================
require_once('lang.php');

// รายการผลงานทั้งหมด (ใช้ทำส่วน "ผลงานอื่น") — เพิ่มผลงานใหม่ให้เพิ่มที่นี่ด้วย
function project_list()
{
    return array(
        array('link' => 'class.auto.php',   'img' => 'img/ex.jpg',    'title' => t('card_auto')),
        array('link' => 'class.pell.php',   'img' => 'img/pe.jpg',    'title' => t('card_pell')),
        array('link' => 'class.pelmil.php', 'img' => 'img/pe2.jpg',   'title' => t('card_pelmil')),
        array('link' => 'class.solar.php',  'img' => 'img/solar.jpg', 'title' => t('card_solar')),
        array('link' => 'class.steam.php',  'img' => 'img/st.jpg',    'title' => t('card_steam')),
        array('link' => 'class.con.php',    'img' => 'img/eng.png',   'title' => t('card_con')),
    );
}

/*
  $p = array(
    'title'     => ชื่อผลงาน (หัวข้อใหญ่)
    'category'  => 'Automation' หรือ 'Engineering' ...
    'cat_link'  => ลิงก์หมวด เช่น 'class.product.php#automation'
    'cover'     => รูปหลัก
    'subhead'   => หัวข้อย่อย (ไม่ใส่ก็ได้)
    'desc'      => array ของย่อหน้า
    'list'      => array ของ bullet (ไม่ใส่ก็ได้)
    'highlight' => ข้อความเด่น เช่น ผลลัพธ์ (ไม่ใส่ก็ได้)
    'client'    => ชื่อผู้ว่าจ้าง (ไม่ใส่ก็ได้)
    'gallery'   => array ของรูปเพิ่มเติม
  )
*/
function project_page($p)
{
    $self    = basename($_SERVER['PHP_SELF']);
    $desc    = $p['desc']    ?? array();
    $list    = $p['list']    ?? array();
    $gallery = $p['gallery'] ?? array();

    // ผลงานอื่น (ไม่รวมหน้านี้) แสดง 3 อัน
    $others = array();
    foreach (project_list() as $o)
    {
        if ($o['link'] != $self) { $others[] = $o; }
    }
    $others = array_slice($others, 0, 3);
    ?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= strip_tags($p['title']) ?> | INTECH Solution</title>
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
    <header class="page-hero detail-hero">
        <div class="home-wrap">
            <nav class="crumbs">
                <a href="class.product.php"><?= t('menu_product') ?></a>
                <span>&rsaquo;</span>
                <a href="<?= $p['cat_link'] ?>"><?= $p['category'] ?></a>
            </nav>
            <h1><?= $p['title'] ?></h1>
            <?php if (!empty($p['client'])) { ?>
                <span class="meta-chip"><?= t('client_label') ?>: <?= htmlspecialchars($p['client']) ?></span>
            <?php } ?>
        </div>
    </header>

    <!-- ===== รูปหลัก + รายละเอียด ===== -->
    <section class="detail-main">
        <div class="home-wrap detail-grid">
            <figure class="detail-cover" data-aos="fade-up">
                <img src="<?= $p['cover'] ?>" alt="<?= strip_tags($p['title']) ?>" data-zoom>
            </figure>

            <div class="detail-info" data-aos="fade-up" data-aos-delay="150">
                <span class="eyebrow"><?= $p['category'] ?></span>
                <?php if (!empty($p['subhead'])) { ?>
                    <h2 class="sec-title"><?= $p['subhead'] ?></h2>
                <?php } ?>

                <?php foreach ($desc as $d) { ?>
                    <p><?= $d ?></p>
                <?php } ?>

                <?php if (count($list) > 0) { ?>
                    <ul class="check-list">
                        <?php foreach ($list as $li) { ?>
                            <li><?= $li ?></li>
                        <?php } ?>
                    </ul>
                <?php } ?>

                <?php if (!empty($p['highlight'])) { ?>
                    <div class="highlight-box"><?= $p['highlight'] ?></div>
                <?php } ?>

                <div class="detail-cta">
                    <strong><?= t('proj_cta_head') ?></strong>
                    <a href="index.php#contact" class="btn-main"><?= t('cta_contact') ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== แกลเลอรี ===== -->
    <?php if (count($gallery) > 0) { ?>
    <section class="detail-gallery">
        <div class="home-wrap">
            <h3 class="sub-head" data-aos="fade-up"><?= t('gallery_head') ?></h3>
            <div class="gal-grid gal-<?= count($gallery) ?>">
                <?php foreach ($gallery as $i => $g) { ?>
                    <figure class="gal-item" data-aos="fade-up" data-aos-delay="<?= $i * 120 ?>">
                        <img src="<?= $g ?>" alt="<?= strip_tags($p['title']) ?> <?= $i + 1 ?>" loading="lazy" data-zoom>
                    </figure>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>

    <!-- ===== ผลงานอื่น ===== -->
    <section class="detail-others">
        <div class="home-wrap">
            <div class="others-head">
                <h3 class="sub-head"><?= t('other_proj') ?></h3>
                <a href="class.product.php" class="back-link"><?= t('back_projects') ?></a>
            </div>
            <div class="proj-grid">
                <?php foreach ($others as $i => $o) { ?>
                    <a class="proj-card" href="<?= $o['link'] ?>" data-aos="fade-up" data-aos-delay="<?= $i * 120 ?>">
                        <div class="proj-img"><img src="<?= $o['img'] ?>" alt="<?= htmlspecialchars($o['title']) ?>" loading="lazy"></div>
                        <div class="proj-body">
                            <h4><?= $o['title'] ?></h4>
                            <span class="proj-more"><?= t('view_detail') ?> &rarr;</span>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </section>

    <footer class="footer">&copy; <?= date('Y') ?> <?= t('footer') ?></footer>

    <!-- ===== กดรูปเพื่อดูใหญ่ ===== -->
    <div class="lightbox" id="lightbox" aria-hidden="true">
        <button class="lb-close" aria-label="ปิด">&times;</button>
        <img src="" alt="">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 80 });

        (function () {
            const lb  = document.getElementById('lightbox');
            const img = lb.querySelector('img');
            document.querySelectorAll('[data-zoom]').forEach(function (el) {
                el.addEventListener('click', function () {
                    img.src = el.src;
                    img.alt = el.alt;
                    lb.classList.add('open');
                });
            });
            function close() { lb.classList.remove('open'); }
            lb.addEventListener('click', function (e) { if (e.target !== img) close(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
        })();
    </script>
</body>
</html>
    <?php
}
