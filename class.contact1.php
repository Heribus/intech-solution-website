<?php
require_once('lang.php');   // ระบบสลับภาษา TH / EN
require_once('seo.php');    // meta description + Open Graph

class contact1{
    function def(){
        ?>
        <!DOCTYPE html>
        <html lang="<?= lang() ?>">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= t('cta_contact') ?> | INTECH Solution</title>
            <?php seo_meta(t('cta_contact') . ' | INTECH Solution', t('contact_sub') . ' Tel 083-063-0059 / 081-135-9147'); ?>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
            <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
            <link rel="icon" type="image/png" href="img/logo.png">
            <link rel="apple-touch-icon" href="img/logo.png">
            <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
        </head>
        <body class="page-light">
            <?php require_once('class.menu.php')?>

            <!-- ===== หัวหน้า ===== -->
            <header class="page-hero">
                <div class="home-wrap">
                    <span class="eyebrow eyebrow-light">Contact</span>
                    <h1><?= t('cta_contact') ?></h1>
                    <p><?= t('contact_sub') ?></p>
                </div>
            </header>

            <!-- ===== การ์ดติดต่อ ===== -->
            <section class="ct-section">
                <div class="home-wrap">
                    <div class="ct-cards">
                        <article class="ct-card" data-aos="fade-up">
                            <span class="ct-ico ct-ico-call">&#9742;</span>
                            <h3>Technical Sale &amp; Consultant</h3>
                            <p class="ct-num">083-063-0059</p>
                            <p class="ct-mail">thepnimit.intech@gmail.com</p>
                            <div class="ct-actions">
                                <a href="tel:0830630059" class="btn-main"><?= t('contact_call') ?></a>
                                <a href="mailto:thepnimit.intech@gmail.com" class="btn-ghost-dark"><?= t('contact_email') ?></a>
                            </div>
                        </article>
                        <article class="ct-card" data-aos="fade-up" data-aos-delay="150">
                            <span class="ct-ico ct-ico-call">&#9742;</span>
                            <h3>Engineering</h3>
                            <p class="ct-num">081-135-9147</p>
                            <p class="ct-mail">pongsit.intech@gmail.com</p>
                            <div class="ct-actions">
                                <a href="tel:0811359147" class="btn-main"><?= t('contact_call') ?></a>
                                <a href="mailto:pongsit.intech@gmail.com" class="btn-ghost-dark"><?= t('contact_email') ?></a>
                            </div>
                        </article>
                        <article class="ct-card" data-aos="fade-up" data-aos-delay="300">
                            <span class="ct-ico ct-ico-fb">
                                <svg viewBox="0 0 48 48" width="28" height="28" aria-hidden="true"><path fill="#fff" d="M26.6 38V26.2h4l.6-4.6h-4.6v-2.9c0-1.3.4-2.3 2.3-2.3h2.4v-4.1c-.4-.1-1.9-.2-3.5-.2-3.5 0-5.8 2.1-5.8 6v3.4h-4v4.6h4V38h4.6z"/></svg>
                            </span>
                            <h3>Facebook</h3>
                            <p class="ct-num">INTECH Solution</p>
                            <p class="ct-mail">facebook.com/SolutionAndConsultant</p>
                            <div class="ct-actions">
                                <a href="https://www.facebook.com/SolutionAndConsultant/" target="_blank" rel="noopener" class="btn-main ct-fb"><?= t('follow_fb') ?></a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- ===== ที่ตั้ง + แผนที่ ===== -->
            <section class="ct-section ct-alt">
                <div class="home-wrap contact-grid">
                    <div data-aos="fade-up">
                        <span class="eyebrow"><?= t('contact_find') ?></span>
                        <h2 class="sec-title">INTECH Solution &amp; Consultant Co., Ltd.</h2>
                        <p class="contact-th">บริษัท อินเทค โซลูชั่น แอนด์ คอนซัลแทนท์ จำกัด</p>
                        <a class="btn-main" href="https://www.google.com/maps?q=13.777978,100.7088495" target="_blank" rel="noopener"><?= t('contact_map') ?> &rarr;</a>
                    </div>
                    <div class="contact-map" data-aos="fade-up" data-aos-delay="150">
                        <iframe src="https://maps.google.com/maps?q=13.777978,100.7088495&z=17&output=embed"
                                loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                                title="แผนที่บริษัท"></iframe>
                    </div>
                </div>
            </section>

            <footer class="footer"><?= t('footer') ?></footer>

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
$page = new contact1();
$page->def();
?>