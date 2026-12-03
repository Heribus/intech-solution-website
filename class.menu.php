<?php
require_once('lang.php');   // ระบบสลับภาษา TH / EN
// ชื่อไฟล์หน้าปัจจุบัน เช่น index.php — ใช้ไฮไลต์เมนูที่กำลังเปิดอยู่
$page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar-intech">
    <!-- โลโก้ + ชื่อบริษัท -->
    <a href="index.php" class="nav-brand">
        <img src="img/logo.png" alt="INTECH">
        <span>INTECH Solutions</span>
    </a>

    <!-- ปุ่มเมนู 3 ขีด (โชว์เฉพาะมือถือ) -->
    <button class="nav-toggle" onclick="document.querySelector('.nav-menu').classList.toggle('open')" aria-label="<?= t('menu_toggle') ?>">&#9776;</button>

    <!-- เมนู -->
    <ul class="nav-menu">
        <li><a href="index.php"    class="<?= $page == 'index.php'    ? 'active' : '' ?>"><?= t('menu_home') ?></a></li>
        <li><a href="class.product.php" class="<?= $page == 'class.product.php' ? 'active' : '' ?>"><?= t('menu_product') ?></a></li>
        <li><a href="class.projective.php" class="<?= $page == 'class.projective.php' ? 'active':''?>"><?=t('menu_projective')?></a></li>
        <li><a href="class.content.php"  class="<?= $page == 'class.content.php'  ? 'active' : '' ?>"><?= t('menu_content') ?></a></li>
        <li><a href="class.contact1.php"  class="<?= $page == 'class.contact1.php'  ? 'active' : '' ?>"><?= t('menu_contact') ?></a></li>
        <!-- ปุ่มสลับภาษา -->
        <li class="lang-switch">
            <!-- ไอคอนลูกโลก -->
            <svg class="lang-globe" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.93 6h-2.95a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.93 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14a8.2 8.2 0 0 1 0-4h3.38a16.5 16.5 0 0 0 0 4H4.26zm.81 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.99 7.99 0 0 1 5.07 16zm2.95-8H5.07a7.99 7.99 0 0 1 4.33-3.56A15.65 15.65 0 0 0 8.02 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66a14.7 14.7 0 0 1 0-4h4.68a14.7 14.7 0 0 1 0 4zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 0 1-4.33 3.56zM16.36 14a16.5 16.5 0 0 0 0-4h3.38a8.2 8.2 0 0 1 0 4h-3.38z"/></svg>
            <a href="?lang=th" class="<?= lang() == 'th' ? 'on' : '' ?>">TH</a>
            <span>|</span>
            <a href="?lang=en" class="<?= lang() == 'en' ? 'on' : '' ?>">EN</a>
        </li>
        <li>
            <a href="class.search.php" class="nav-search" id="navSearch" aria-label="<?= t('search_label') ?>">
                <svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            </a>
        </li>
    </ul>
</nav>

<!-- ===== กล่องค้นหา + คำแนะนำ ===== -->
<div class="sbox" id="sbox" hidden>
    <div class="sbox-backdrop" id="sboxBackdrop"></div>
    <div class="sbox-panel" role="dialog" aria-label="<?= t('search_label') ?>">
        <div class="sbox-bar">
            <button type="button" class="sbox-back" id="sboxClose" aria-label="<?= t('search_close') ?>">
                <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            </button>
            <form class="sbox-form" action="class.search.php" method="get" role="search" autocomplete="off">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" name="q" id="sboxInput" placeholder="<?= htmlspecialchars(t('search_ph')) ?>" aria-label="<?= t('search_label') ?>" maxlength="100">
                <button type="button" class="sbox-clear" id="sboxClear" aria-label="Clear" hidden>&times;</button>
            </form>
        </div>
        <div class="sbox-results" id="sboxResults"></div>
    </div>
</div>

<!-- ===== ปุ่มกลับขึ้นด้านบน ===== -->
<button id="toTop" class="to-top" aria-label="<?= t('to_top') ?>">
    <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
        <path fill="currentColor" d="M12 8l-6 6 1.41 1.41L12 10.83l4.59 4.58L18 14z"/>
    </svg>
</button>

<!-- ===== ปุ่มติดต่อลอย (ทุกหน้า) ===== -->
<div class="fab" id="fab">
    <div class="fab-list">
        <a href="tel:0830630059" class="fab-item"><span class="fab-label">Technical Sale · 083-063-0059</span><span class="fab-ico fab-call">&#9742;</span></a>
        <a href="tel:0811359147" class="fab-item"><span class="fab-label">Engineering · 081-135-9147</span><span class="fab-ico fab-call">&#9742;</span></a>
        <a href="mailto:thepnimit.intech@gmail.com" class="fab-item"><span class="fab-label">Email</span><span class="fab-ico fab-mail">&#9993;</span></a>
        <a href="https://www.facebook.com/SolutionAndConsultant/" target="_blank" rel="noopener" class="fab-item"><span class="fab-label">Facebook</span>
            <span class="fab-ico fab-fb"><svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true"><path fill="#fff" d="M26.6 38V26.2h4l.6-4.6h-4.6v-2.9c0-1.3.4-2.3 2.3-2.3h2.4v-4.1c-.4-.1-1.9-.2-3.5-.2-3.5 0-5.8 2.1-5.8 6v3.4h-4v4.6h4V38h4.6z"/></svg></span></a>
    </div>
    <button type="button" class="fab-main" id="fabToggle" aria-expanded="false" aria-label="<?= t('cta_contact') ?>">
        <svg class="fab-open" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/></svg>
        <svg class="fab-close" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ปุ่มติดต่อลอย: กดเพื่อกางเมนู / กดที่อื่นหรือ Esc เพื่อปิด
    const fab = document.getElementById('fab');
    const fabBtn = document.getElementById('fabToggle');
    function fabSet(open) {
        fab.classList.toggle('open', open);
        fabBtn.setAttribute('aria-expanded', open);
    }
    fabBtn.addEventListener('click', function () { fabSet(!fab.classList.contains('open')); });
    document.addEventListener('click', function (e) { if (!fab.contains(e.target)) fabSet(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') fabSet(false); });

    const btn = document.getElementById('toTop');

    // เลื่อนลงเกิน 400px ค่อยโชว์ปุ่ม
    window.addEventListener('scroll', function () {
        if (window.scrollY > 200) {
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    });

    // กดแล้วเลื่อนขึ้นบนสุดแบบนุ่ม ๆ
    btn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>

<script>
// ===== ค้นหา: เปิดกล่อง, แสดงคำแนะนำขณะพิมพ์ (ดึงจาก search_api.php) =====
(function () {
    const box = document.getElementById('sbox');
    const input = document.getElementById('sboxInput');
    const out = document.getElementById('sboxResults');
    const clear = document.getElementById('sboxClear');
    const T = {
        all: <?= json_encode(t('search_all'), JSON_UNESCAPED_UNICODE) ?>,
        none: <?= json_encode(t('search_none'), JSON_UNESCAPED_UNICODE) ?>,
        didyou: <?= json_encode(t('search_didyou'), JSON_UNESCAPED_UNICODE) ?>
    };
    let timer = null, seq = 0, active = -1;

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    // ครอบ <mark> รอบคำที่พิมพ์ (escape ก่อนเสมอ)
    function hl(text, q) {
        const words = q.trim().split(/\s+/).filter(Boolean).map(function (w) {
            return esc(w).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        });
        const safe = esc(text);
        if (!words.length) return safe;
        return safe.replace(new RegExp('(' + words.join('|') + ')', 'gi'), '<mark>$1</mark>');
    }

    function render(q, data) {
        active = -1;
        if (!q.trim()) { out.innerHTML = ''; return; }
        let html = '';
        if (data.items.length) {
            html += data.items.map(function (it) {
                const ext = /^https?:/.test(it.link) ? ' target="_blank" rel="noopener"' : '';
                return '<a class="sbox-item" href="' + esc(it.link) + '"' + ext + '>' +
                    (it.img ? '<img src="' + esc(it.img) + '" alt="">' : '<span class="sbox-noimg"></span>') +
                    '<span><em>' + esc(it.type) + '</em><b>' + hl(it.title, q) + '</b><small>' + hl(it.desc, q) + '</small></span></a>';
            }).join('');
            html += '<a class="sbox-all" href="class.search.php?q=' + encodeURIComponent(q) + '">' + esc(T.all) + ' “' + esc(q) + '” &rarr;</a>';
        } else {
            html += '<div class="sbox-none">' + esc(T.none) + ' “' + esc(q) + '”</div>';
            if (data.didyou) {
                html += '<button type="button" class="sbox-didyou" data-q="' + esc(data.didyou) + '">' + esc(T.didyou) + ' <b>' + esc(data.didyou) + '</b> ?</button>';
            }
        }
        out.innerHTML = html;
    }

    function load(q) {
        if (!q.trim()) { seq++; render(q, null); return; }
        const my = ++seq;
        fetch('search_api.php?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (my === seq) render(q, d); })
            .catch(function () {});
    }

    function open() {
        document.querySelector('.nav-menu').classList.remove('open');
        box.hidden = false;
        document.body.classList.add('sbox-open');
        load(input.value);
        input.focus();
    }
    function close() {
        box.hidden = true;
        document.body.classList.remove('sbox-open');
    }

    document.getElementById('navSearch').addEventListener('click', function (e) { e.preventDefault(); open(); });
    document.getElementById('sboxClose').addEventListener('click', close);
    document.getElementById('sboxBackdrop').addEventListener('click', close);

    input.addEventListener('input', function () {
        clear.hidden = !input.value;
        clearTimeout(timer);
        timer = setTimeout(function () { load(input.value); }, 150);
    });
    clear.addEventListener('click', function () {
        input.value = '';
        clear.hidden = true;
        load('');
        input.focus();
    });

    // กดคำแนะนำ (chip / "คุณหมายถึง") → ใส่คำลงช่องแล้วค้นต่อ
    out.addEventListener('click', function (e) {
        const b = e.target.closest('[data-q]');
        if (!b) return;
        input.value = b.getAttribute('data-q');
        clear.hidden = false;
        load(input.value);
        input.focus();
    });

    // ลูกศรขึ้น/ลง เลือกรายการ, Enter เปิดรายการที่เลือก, Esc ปิด
    document.addEventListener('keydown', function (e) {
        if (box.hidden) return;
        const links = out.querySelectorAll('.sbox-item, .sbox-all');
        if (e.key === 'Escape') { close(); return; }
        if (!links.length) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            active = (active + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
            links.forEach(function (l, i) { l.classList.toggle('on', i === active); });
            links[active].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && active >= 0) {
            e.preventDefault();
            links[active].click();
        }
    });

    // กด "/" ที่ไหนก็ได้ (ที่ไม่ใช่ช่องพิมพ์) เพื่อเปิดค้นหา
    document.addEventListener('keydown', function (e) {
        const tag = (document.activeElement && document.activeElement.tagName) || '';
        if (e.key === '/' && box.hidden && !/INPUT|TEXTAREA|SELECT/.test(tag)) { e.preventDefault(); open(); }
    });
})();
</script>