<?php
// =====================================================
//  lang.php — ระบบสลับภาษา TH / EN
//  วิธีใช้ในหน้าเว็บ :  echo t('ชื่อkey');
//  เพิ่มข้อความใหม่ : เพิ่ม key เดียวกันทั้งฝั่ง 'th' และ 'en'
// =====================================================

// ---------- เลือกภาษา (จำไว้ใน session) ----------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['lang']) && in_array($_GET['lang'], ['th', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$GLOBALS['lang'] = $_SESSION['lang'] ?? 'th';

// ---------- คำแปล ----------
$GLOBALS['text'] = [

    // ================= ภาษาไทย =================
    'th' => [
        // เมนู
        'menu_home'    => 'หน้าแรก',
        'menu_product' => 'ผลงานและบริการ',
        'menu_projective' => 'Projective',
        'menu_content' => 'Content',
        'menu_contact' => 'ติดต่อเรา',
        'menu_toggle'  => 'เมนู',
        'to_top'       => 'กลับขึ้นด้านบน',

        // ใช้หลายหน้า
        'follow_fb'    => 'Follow Us on Facebook',
        'footer'       => 'บริษัท อินเทค โซลูชั่น แอนด์ คอนซัลแทนท์ จำกัด',
        'client'       => 'ผู้ว่าจ้าง : ',
        'auto_text'    => 'การนำระบบ Automation เข้ามายกระดับการผลิต ลดการพึ่งพาแรงงาน เพิ่มความแม่นยำ ลดความผิดพลาด เพิ่มการควบคุมและตัดสินใจได้อย่างมีประสิทธิภาพสูงสุด เพื่อช่วยลดต้นทุน ลดการสูญเสีย และสร้างผลิตภัณฑ์คุณภาพดีที่สุด',
        'iot_text'     => 'เชื่อมต่อทุกอุปกรณ์เข้ากับอินเทอร์เน็ต เพื่อสื่อสารแลกเปลี่ยนข้อมูล และควบคุมการทำงานได้ผ่านระบบออนไลน์ ตรวจสอบวิเคราะห์ข้อมูล ได้ทันท่วงที ต่อยอดการนำข้อมูลไปวิเคราะห์ การใช้พลังงาน ต้นทุนรองรับการเติบโตในยุคอุตสาหกรรมดิจิทัล',
        'eng_text'     => 'งานด้านวิศวกรรมไฟฟ้า ระบบควบคุม Solar Cell และอื่นๆที่เกี่ยวข้อง ครอบคลุมตั้งแต่การให้คำปรึกษา ออกแบบ ติดตั้งและทดสอบระบบ โดยทีมงานที่มีประสบการณ์ ใส่ใจคุณภาพและรายละเอียดในทุกขั้นตอน',

        // index.php
        'about_title'  => 'ABOUT US',
        'about_p1'     => 'บริษัทให้บริการจัดทำระบบ Automation ระบบ IoT และการบริการด้านการจัดการพลังงานสำหรับภาคอุตสาหกรรม โดยมุ่งเน้นการปรับปรุงประสิทธิภาพกระบวนการผลิตโดยการนำระบบควบคุมอัตโนมัติเข้ามาใช้งาน เป้าหมายเพื่อลดการพึ่งแรงงาน ลดความผิดพลาดจาก Human Error เพิ่มผลผลิตให้แก่ลูกค้าผ่านระบบอัตโนมัติที่เชื่อถือได้',
        'about_p2'     => 'เรามีทีมผู้เชี่ยวชาญด้านระบบ Automation และ IoT ครอบคุลมตั้งแต่การให้คำปรึกษา ออกแบบระบบ บริการติดตั้งและทดสอบระบบ นอกจากนี้ยังมี ทีมวิศวกรไฟฟ้า ให้บริการงานด้านวิศวกรรมไฟฟ้า เเละอื่นๆที่เกี่ยวข้อง โดยทีมงานที่มีประสบการณ์ ที่ใส่ใจคุณภาพและรายละเอียดในทุกขั้นตอนของโครงการ',
        'see_service'  => 'Click to See Our Service',

        // index.php (หน้าแรกแบบใหม่)
        'hero_title'   => 'ระบบอัตโนมัติและ IoT สำหรับโรงงานอุตสาหกรรม',
        'hero_sub'     => 'ออกแบบ ติดตั้ง และดูแลระบบควบคุม PLC / SCADA, IoT และงานวิศวกรรมไฟฟ้า ครบจบในที่เดียว',
        'cta_contact'  => 'ติดต่อเรา',
        'all_service'  => 'ดูผลงานและบริการทั้งหมด',
        'about_head'   => 'ยกระดับการผลิตด้วยระบบอัตโนมัติที่เชื่อถือได้',
        'about_pt1'    => 'ลดการพึ่งแรงงานและความผิดพลาดจาก Human Error',
        'about_pt2'    => 'ติดตามและวิเคราะห์ข้อมูลเครื่องจักรแบบเรียลไทม์',
        'about_pt3'    => 'ออกแบบ ติดตั้ง และทดสอบระบบไฟฟ้าและ Solar Cell',
        'svc_head'     => 'บริการของเรา',

        // class.product.php (แบบใหม่)
        'prod_title'   => 'ผลงานและบริการของเรา',
        'prod_sub'     => 'ตัวอย่างโครงการด้านระบบอัตโนมัติ IoT และวิศวกรรมไฟฟ้าที่เราออกแบบและติดตั้งให้ลูกค้าในไทยและต่างประเทศ',
        'view_detail'  => 'ดูรายละเอียด',
        'iot_cta_head' => 'อยากเชื่อมเครื่องจักรของคุณเข้าระบบ IoT?',
        'iot_cta_text' => 'ปรึกษาเราได้ตั้งแต่การเก็บข้อมูลเครื่องจักร Dashboard แบบเรียลไทม์ ไปจนถึงการวิเคราะห์การใช้พลังงาน',

        // หน้ารายละเอียดผลงาน (project_layout.php)
        'client_label' => 'ผู้ว่าจ้าง',
        'gallery_head' => 'ภาพจากหน้างาน',
        'other_proj'   => 'ผลงานอื่นที่น่าสนใจ',
        'back_projects'=> '← กลับไปหน้าผลงานทั้งหมด',
        'proj_cta_head'=> 'สนใจระบบแบบนี้สำหรับโรงงานของคุณ?',

        // class.product.php (ชื่อการ์ด)
        'card_solar'   => 'ติดตั้งระบบ Solar Rooftop 10 kW',
        'card_steam'   => 'ติดตั้งระบบ Steam เครื่องอัดเม็ดอาหารสัตว์',
        'card_con'     => 'ติดตั้งระบบควบคุมเครื่องอัดเม็ดอาหารสัตว์',
        'card_auto'    => 'ระบบควบคุม Extruder อัตโนมัติ',
        'card_pell'    => 'ระบบ Heating อัตโนมัติ เครื่องอัดเม็ดอาหารสัตว์',
        'card_pelmil'  => 'ระบบอัดจารบีอัตโนมัติ เครื่องอัดเม็ดอาหารสัตว์',

        // class.auto.php
        'auto_head'    => 'โปรแกรมควบคุมเครื่อง Extruder อัตโนมัติ',
        'auto_li1'     => 'ประมวลผลโดย PLC ทำให้เครื่องจักรทำงานได้เต็มประสิทธิภาพและได้โปรดักส์ที่ดีที่สุด',
        'auto_li2'     => 'ลดภาระ ต้นทุน การพึ่งพาคนควบคุมเครื่องจักร มีความแม่นยำในการสั่งงาน',
        'auto_li3'     => 'Interlock การทำงานและตัดการทำงานจากสัญญาณ Safety ป้องกันเครื่องจักรเสียหาย',
        'auto_li4'     => 'Alarm และแสดงข้อความกรณีที่เครื่องจักรเกิดความผิดปกติ Machine Run Hour Data',

        // class.pell.php
        'pell_desc'    => 'โครงการปรับปรุงระบบ Heating เครื่องอัดเม็ดอาหารสัตว์ ณ โรงงานผลิตอาหารสัตว์ CP.VN. - Binh Duong ประเทศเวียดนาม',

        // class.pelmil.php
        'pelmil_desc'  => 'โครงการปรับปรุงระบบการอัดจารบี เครื่องอัดเม็ดอาหารสัตว์ ณ โรงงานผลิตอาหารสัตว์ CP.VN. - Hanoi ประเทศเวียดนาม',

        // class.solar.php
        'solar_desc1'  => 'ระบบผลิตไฟฟ้าจากพลังงานแสงอาทิตย์ ขนาด 10 กิโลวัตต์ อำเภอปากช่อง จังหวัดนครราชสีมา พร้อมระบบ Monitoring ผ่านมือถือ',
        'solar_desc2'  => 'ลดค่าไฟได้เฉลี่ยเดือนละ 4,000 - 5,000 บาท',

        // class.steam.php
        'steam_title'  => 'ติดตั้งระบบ Steam สำหรับเครื่องอัดเม็ดอาหารสัตว์',
        'steam_desc'   => 'งานติดตั้งระบบ Steam เครื่องอัดเม็ดในโรงงานผลิตอาหารสัตว์ เพื่อให้สามารถรองรับการใช้งานกับโปรแกรม Smart Pellet ไซต์งานโรงงานผลิตอาหารสัตว์ SPM Farm อ.สีคิ้ว จ.นครราชสีมา',

        // class.con.php
        'con_title'    => 'ติดตั้งระบบไฟฟ้า ควบคุมเครื่องอัดเม็ดอาหารสัตว์ (Smart Pellet)',
        'con_desc'     => 'งานติดตั้งระบบควบคุม เครื่องอัดเม็ดในโรงงานผลิตอาหารสัตว์ เพื่อให้สามารถรองรับการใช้งานกับโปรแกรม Smart Pellet ไซต์งานโรงงานผลิตอาหารสัตว์ SPM Farm อ.สีคิ้ว จ.นครราชสีมา',

        // ค้นหา (class.menu.php / class.search.php)
        'search_label'    => 'ค้นหา',
        'search_ph'       => 'ค้นหา เช่น Solar, PLC, เครื่องอัดเม็ด...',
        'search_all'      => 'ดูผลการค้นหาทั้งหมดสำหรับ',
        'search_none'     => 'ไม่พบผลการค้นหาสำหรับ',
        'search_hint'     => 'ลองใช้คำอื่น เช่น Solar, PLC, IoT หรือ ติดต่อ',
        'search_found'    => 'พบ %d รายการสำหรับ',
        'search_didyou'   => 'คุณหมายถึง',
        'search_enter'    => 'พิมพ์คำที่ต้องการค้นหา',
        'search_close'    => 'ปิด',
        'search_type_page'    => 'หน้าเว็บ',
        'search_type_project' => 'ผลงาน',
        'search_type_service' => 'บริการ',
        'search_type_contact' => 'ติดต่อ',

        // สไลด์รูปหน้าแรก
        'slide_1'         => 'ระบบ SCADA / Automation',
        'slide_2'         => 'ตู้ควบคุมเครื่องจักร',
        'slide_3'         => 'ระบบ Solar Rooftop',
        'slide_4'         => 'ไซโลอุตสาหกรรม',
        'slide_5'         => 'ตู้ควบคุม PLC',
        'slide_6'         => 'หน้าจอ IoT Dashboard',
        'slide_7'         => 'งานระบบไฟฟ้า',
        'slide_prev'      => 'ก่อนหน้า',
        'slide_next'      => 'ถัดไป',

        // class.contact1.php
        'contact_sub'     => 'ปรึกษาเรื่องระบบอัตโนมัติ IoT และงานวิศวกรรมไฟฟ้ากับทีมงานของเรา',
        'contact_call'    => 'โทรเลย',
        'contact_email'   => 'ส่งอีเมล',
        'contact_map'     => 'เปิดใน Google Maps',
        'contact_find'    => 'ที่ตั้งบริษัท',
    ],

    // ================= English =================
    'en' => [
        // เมนู
        'menu_home'    => 'Home',
        'menu_product' => 'Product & Service',
        'menu_projective' => 'Projective',
        'menu_content' => 'Content',
        'menu_contact' => 'Contact',
        'menu_toggle'  => 'Menu',
        'to_top'       => 'Back to top',

        // ใช้หลายหน้า
        'follow_fb'    => 'Follow Us on Facebook',
        'footer'       => 'INTECH Solution & Consultant Co., Ltd.',
        'client'       => 'Client : ',
        'auto_text'    => 'We bring automation into your production to reduce labor dependency, increase precision, cut errors and give you better control and decision-making, lowering costs and waste while producing the best-quality products.',
        'iot_text'     => 'Connect every device to the internet to exchange data and control operations online. Monitor and analyze data in real time, and use it to optimize energy use and costs as you grow in the era of digital industry.',
        'eng_text'     => 'Electrical engineering, Solar Cell control systems and related work, from consulting and design to installation and commissioning, by an experienced team that cares about quality and detail at every step.',

        // index.php
        'about_title'  => 'ABOUT US',
        'about_p1'     => 'We provide Automation systems, IoT solutions and energy management services for the industrial sector, focusing on improving production efficiency through automatic control systems. Our goal is to reduce labor dependency, eliminate human error and increase our customers\' productivity with reliable automation.',
        'about_p2'     => 'Our team of Automation and IoT specialists covers everything from consulting and system design to installation and commissioning. We also have an electrical engineering team providing electrical works and related services, with experienced staff who care about quality and detail in every step of the project.',
        'see_service'  => 'Click to See Our Service',

        // index.php (new homepage)
        'hero_title'   => 'Automation & IoT for Industrial Plants',
        'hero_sub'     => 'We design, install and support PLC / SCADA control, IoT and electrical engineering, all in one place.',
        'cta_contact'  => 'Contact Us',
        'all_service'  => 'See all projects & services',
        'about_head'   => 'Raising productivity with reliable automation',
        'about_pt1'    => 'Less labor dependency and fewer human errors',
        'about_pt2'    => 'Real-time machine monitoring and analytics',
        'about_pt3'    => 'Design, installation and testing of electrical & solar systems',
        'svc_head'     => 'Our Services',

        // class.product.php (new)
        'prod_title'   => 'Our Projects & Services',
        'prod_sub'     => 'Selected automation, IoT and electrical engineering projects we have designed and installed for customers in Thailand and abroad.',
        'view_detail'  => 'View details',
        'iot_cta_head' => 'Want to connect your machines to IoT?',
        'iot_cta_text' => 'Talk to us about machine data collection, real-time dashboards and energy-use analytics.',

        // project detail pages (project_layout.php)
        'client_label' => 'Client',
        'gallery_head' => 'On-site photos',
        'other_proj'   => 'Other projects',
        'back_projects'=> '← Back to all projects',
        'proj_cta_head'=> 'Interested in a similar system for your plant?',

        // class.product.php (ชื่อการ์ด)
        'card_solar'   => 'Solar Rooftop 10 kW Installation',
        'card_steam'   => 'Steam System Installation for Pellet Mill',
        'card_con'     => 'Control System Installation for Pellet Mill',
        'card_auto'    => 'Extruder Automatic System',
        'card_pell'    => 'Pellet Mill Auto Heating System',
        'card_pelmil'  => 'Pellet Mill Auto Grease System',

        // class.auto.php
        'auto_head'    => 'Automatic Extruder Control Program',
        'auto_li1'     => 'PLC-based processing lets the machine run at full efficiency and deliver the best product quality',
        'auto_li2'     => 'Reduces workload, cost and dependence on machine operators, with precise control',
        'auto_li3'     => 'Interlocks and cut-off on Safety signals protect the machine from damage',
        'auto_li4'     => 'Alarms and messages when the machine malfunctions, plus Machine Run Hour Data',

        // class.pell.php
        'pell_desc'    => 'Heating system upgrade for pellet mills at the CP.VN feed mill - Binh Duong, Vietnam',

        // class.pelmil.php
        'pelmil_desc'  => 'Automatic greasing system upgrade for pellet mills at the CP.VN feed mill - Hanoi, Vietnam',

        // class.solar.php
        'solar_desc1'  => '10 kW solar power system in Pak Chong, Nakhon Ratchasima, with mobile monitoring',
        'solar_desc2'  => 'Saves an average of 4,000 - 5,000 THB per month on electricity',

        // class.steam.php
        'steam_title'  => 'Steam System Installation for Pellet Mill',
        'steam_desc'   => 'Installation of a steam system for pellet mills in a feed mill, ready for use with the Smart Pellet program. Site: SPM Farm feed mill, Sikhio, Nakhon Ratchasima',

        // class.con.php
        'con_title'    => 'Electrical & Control System Installation for Pellet Mill (Smart Pellet)',
        'con_desc'     => 'Installation of pellet mill control systems in a feed mill, ready for use with the Smart Pellet program. Site: SPM Farm feed mill, Sikhio, Nakhon Ratchasima',

        // search (class.menu.php / class.search.php)
        'search_label'    => 'Search',
        'search_ph'       => 'Search e.g. Solar, PLC, pellet mill...',
        'search_all'      => 'See all results for',
        'search_none'     => 'No results for',
        'search_hint'     => 'Try different keywords, e.g. Solar, PLC, IoT or Contact',
        'search_found'    => '%d result(s) for',
        'search_didyou'   => 'Did you mean',
        'search_enter'    => 'Type what you are looking for',
        'search_close'    => 'Close',
        'search_type_page'    => 'Page',
        'search_type_project' => 'Project',
        'search_type_service' => 'Service',
        'search_type_contact' => 'Contact',

        // home slideshow
        'slide_1'         => 'SCADA / Automation system',
        'slide_2'         => 'Machine control cabinet',
        'slide_3'         => 'Solar Rooftop system',
        'slide_4'         => 'Industrial silo',
        'slide_5'         => 'PLC control panel',
        'slide_6'         => 'IoT dashboard',
        'slide_7'         => 'Electrical works',
        'slide_prev'      => 'Previous',
        'slide_next'      => 'Next',

        // class.contact1.php
        'contact_sub'     => 'Talk to our team about automation, IoT and electrical engineering.',
        'contact_call'    => 'Call now',
        'contact_email'   => 'Send email',
        'contact_map'     => 'Open in Google Maps',
        'contact_find'    => 'Find us',
    ],
];

// ---------- ฟังก์ชัน ----------
// ดึงข้อความตามภาษาที่เลือก
function t($key)
{
    $lang = $GLOBALS['lang'];
    return $GLOBALS['text'][$lang][$key] ?? $key;
}

// ภาษาปัจจุบัน ('th' หรือ 'en') ใช้กับ <html lang="...">
function lang()
{
    return $GLOBALS['lang'];
}
