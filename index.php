<?php require_once('lang.php'); require_once('seo.php'); ?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTECH Solution | <?= t('hero_title') ?></title>
    <?php seo_meta('INTECH Solution | ' . t('hero_title'), t('hero_sub')); ?>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="apple-touch-icon" href="img/logo.png">
</head>
<body>
    <?php require_once('class.menu.php');?>
    <section class="heto hero hero-home">
    <!-- ข้อความหลัก + ปุ่ม -->
    <div class="hero-text" data-aos="fade-up">
        <span class="eyebrow eyebrow-light">Automation · IoT · Energy</span>
        <h1><?= t('hero_title') ?></h1>
        <p><?= t('hero_sub') ?></p>
        <div class="hero-cta">
            <a href="class.product.php" class="btn-main"><?= t('all_service') ?></a>
            <a href="#contact" class="btn-ghost"><?= t('cta_contact') ?></a>
        </div>
    </div>

    <?php
    // รูปสไลด์ : ไฟล์รูป => key คำอธิบายใน lang.php (เพิ่มรูปได้โดยเพิ่มบรรทัดตรงนี้)
    $slides = array(
        'img/scada.jpg'          => 'slide_1',
        'img/machine.jpg'        => 'slide_2',
        'img/solar.jpg'          => 'slide_3',
        'img/silo.jpg'           => 'slide_4',
        'img/plc.png'            => 'slide_5',
        'img/iot-dashboard.jpg'  => 'slide_6',
        'img/electrical.jpg'     => 'slide_7',
    );
    ?>
    <div class="cf" id="cf" aria-roledescription="carousel">
        <button type="button" class="hero-arrow prev" id="cfPrev" aria-label="<?= t('slide_prev') ?>">&#10094;</button>
        <div class="cf-stage" id="cfStage">
            <?php foreach ($slides as $img => $key) { ?>
                <figure class="cf-slide">
                    <img src="<?= $img ?>" alt="<?= htmlspecialchars(t($key)) ?>" draggable="false">
                    <figcaption><?= t($key) ?></figcaption>
                </figure>
            <?php } ?>
        </div>
        <button type="button" class="hero-arrow next" id="cfNext" aria-label="<?= t('slide_next') ?>">&#10095;</button>
        <div class="cf-dots" id="cfDots"></div>
    </div>
</section>

    <!-- ===== About ===== -->
    <section class="home-about" id="about">
        <div class="home-wrap about-grid">
            <div data-aos="fade-up">
                <span class="eyebrow"><?= t('about_title') ?></span>
                <h2 class="sec-title"><?= t('about_head') ?></h2>
                <p><?= t('about_p1') ?></p>
                <p><?= t('about_p2') ?></p>
            </div>
            <ul class="about-points" data-aos="fade-up" data-aos-delay="150">
                <li><span class="pt-no">01</span><div><strong>Automation</strong><?= t('about_pt1') ?></div></li>
                <li><span class="pt-no">02</span><div><strong>IoT</strong><?= t('about_pt2') ?></div></li>
                <li><span class="pt-no">03</span><div><strong>Engineering</strong><?= t('about_pt3') ?></div></li>
            </ul>
        </div>
    </section>

    <!-- ===== บริการ ===== -->
    <section class="home-services">
        <div class="home-wrap">
            <div class="sec-head" data-aos="fade-up">
                <span class="eyebrow">Services</span>
                <h2 class="sec-title"><?= t('svc_head') ?></h2>
            </div>
            <div class="svc-grid">
                <a class="svc-card" href="class.product.php#automation" data-aos="fade-up" data-aos-delay="0">
                    <div class="svc-img"><img src="img/auto.png" alt="Automation Systems"></div>
                    <div class="svc-body">
                        <h3>Automation Systems</h3>
                        <p><?= t('auto_text') ?></p>
                    </div>
                </a>
                <a class="svc-card" href="class.product.php#iot" data-aos="fade-up" data-aos-delay="150">
                    <div class="svc-img"><img src="img/iot.png" alt="IoT Solutions"></div>
                    <div class="svc-body">
                        <h3>IoT Solutions</h3>
                        <p><?= t('iot_text') ?></p>
                    </div>
                </a>
                <a class="svc-card" href="class.product.php#engineering" data-aos="fade-up" data-aos-delay="300">
                    <div class="svc-img"><img src="img/eng.png" alt="Engineering Services"></div>
                    <div class="svc-body">
                        <h3>Engineering Services</h3>
                        <p><?= t('eng_text') ?></p>
                    </div>
                </a>
            </div>
            <div class="svc-more" data-aos="fade-up">
                <a href="class.product.php" class="btn-main"><?= t('all_service') ?> &rarr;</a>
            </div>
        </div>
    </section>

    <!-- ===== ติดต่อ + แผนที่ ===== -->
    <section class="home-contact" id="contact">
        <div class="home-wrap contact-grid">
            <div class="contact-info" data-aos="fade-up">
                <span class="eyebrow"><?= t('cta_contact') ?></span>
                <h2 class="sec-title">INTECH Solution &amp; Consultant Co., Ltd.</h2>
                <p class="contact-th">บริษัท อินเทค โซลูชั่น แอนด์ คอนซัลแทนท์ จำกัด</p>

                <div class="contact-card">
                    <h4>Technical Sale &amp; Consultant</h4>
                    <a href="tel:0830630059">&#9742; 083-063-0059</a>
                    <a href="mailto:thepnimit.intech@gmail.com">&#9993; thepnimit.intech@gmail.com</a>
                </div>
                <div class="contact-card">
                    <h4>Engineering</h4>
                    <a href="tel:0811359147">&#9742; 081-135-9147</a>
                    <a href="mailto:pongsit.intech@gmail.com">&#9993; pongsit.intech@gmail.com</a>
                </div>

                <a class="fb-link" href="https://www.facebook.com/SolutionAndConsultant/" target="_blank" rel="noopener">
                    <svg viewBox="0 0 48 48" width="28" height="28" aria-hidden="true">
                        <circle cx="24" cy="24" r="24" fill="#1877F2"/>
                        <path fill="#fff" d="M26.6 38V26.2h4l.6-4.6h-4.6v-2.9c0-1.3.4-2.3 2.3-2.3h2.4v-4.1c-.4-.1-1.9-.2-3.5-.2-3.5 0-5.8 2.1-5.8 6v3.4h-4v4.6h4V38h4.6z"/>
                    </svg>
                    <?= t('follow_fb') ?>
                </a>
            </div>
            <div class="contact-map" data-aos="fade-up" data-aos-delay="150">
                <iframe src="https://maps.google.com/maps?q=13.777978,100.7088495&z=17&output=embed"
                        loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                        title="แผนที่บริษัท"></iframe>
            </div>
        </div>
    </section>
    <footer class="footer">&copy; <?= date('Y') ?> <?= t('footer') ?></footer>
    <script>
// ===== สไลด์รูปหน้าแรก (Coverflow) =====
(function () {
    const root = document.getElementById('cf');
    const slides = Array.from(root.querySelectorAll('.cf-slide'));
    const dotsBox = document.getElementById('cfDots');
    const n = slides.length;
    const AUTO = 2000;      // เลื่อนอัตโนมัติทุกกี่มิลลิวินาที (0 = ปิด)
    let cur = 0, timer = null;

    const dots = slides.map(function (_, i) {
        const b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', (i + 1) + '/' + n);
        b.addEventListener('click', function () { go(i); });
        dotsBox.appendChild(b);
        return b;
    });

    function render() {
        slides.forEach(function (s, i) {
            let d = i - cur;                         // ระยะจากรูปกลาง (วนรอบ)
            if (d > n / 2) d -= n;
            if (d < -n / 2) d += n;
            const a = Math.abs(d);
            s.style.setProperty('--o', d);
            s.style.setProperty('--a', a);
            s.style.zIndex = 10 - a;
            s.classList.toggle('on', d === 0);
            s.classList.toggle('far', a > 2);
        });
        dots.forEach(function (b, i) { b.classList.toggle('on', i === cur); });
    }
    function go(i) { cur = (i + n) % n; render(); restart(); }

    function restart() {
        clearInterval(timer);
        if (AUTO) {
            timer = setInterval(function () { cur = (cur + 1) % n; render(); }, AUTO);
        }
    }

    document.getElementById('cfPrev').addEventListener('click', function () { go(cur - 1); });
    document.getElementById('cfNext').addEventListener('click', function () { go(cur + 1); });
    slides.forEach(function (s, i) { s.addEventListener('click', function () { if (i !== cur) go(i); }); });

    // ปัดซ้าย/ขวาบนมือถือ
    let startX = null;
    root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; clearInterval(timer); }, { passive: true });
    root.addEventListener('touchend', function (e) {
        if (startX === null) return;
        const diff = e.changedTouches[0].clientX - startX;
        if (diff < -40) go(cur + 1); else if (diff > 40) go(cur - 1); else restart();
        startX = null;
    });

    render();
    restart();
})();
</script>
<!-- แอนิเมชันตอนเลื่อนหน้าจอ (AOS) -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,   // ความเร็วแอนิเมชัน (มิลลิวินาที)
        once: true,      // เล่นครั้งเดียว ไม่เล่นซ้ำตอนเลื่อนขึ้นลง
        offset: 80       // เริ่มเล่นเมื่อเลื่อนมาถึงก่อนตัว element 80px
    });
</script>
</body>
</html>