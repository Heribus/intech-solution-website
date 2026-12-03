<?php
// ชื่อไฟล์หน้าปัจจุบัน เช่น index.php — ใช้ไฮไลต์เมนูที่กำลังเปิดอยู่
$page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar-intech">
    <!-- โลโก้ + ชื่อบริษัท -->
    <a href="index.php" class="nav-brand">
        <img src="images/logo.png" alt="INTECH">
        <span>INTECH Solutions</span>
    </a>

    <!-- ปุ่มเมนู 3 ขีด (โชว์เฉพาะมือถือ) -->
    <button class="nav-toggle" onclick="document.querySelector('.nav-menu').classList.toggle('open')" aria-label="เมนู">&#9776;</button>

    <!-- เมนู -->
    <ul class="nav-menu">
        <li><a href="index.php"    class="<?= $page == 'index.php'    ? 'active' : '' ?>">Home</a></li>
        <li><a href="services.php" class="<?= $page == 'services.php' ? 'active' : '' ?>">Product &amp; Services</a></li>
        <li><a href="content.php"  class="<?= $page == 'content.php'  ? 'active' : '' ?>">Content</a></li>
        <li><a href="contact.php"  class="<?= $page == 'contact.php'  ? 'active' : '' ?>">Contact</a></li>
        <li>
            <a href="#" class="nav-search" aria-label="ค้นหา">
                <svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            </a>
        </li>
    </ul>
</nav>
