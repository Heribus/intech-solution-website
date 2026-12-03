<?php
// =====================================================
//  search_index.php — ระบบค้นหาของเว็บ
//  เพิ่มหน้า/ผลงานใหม่ให้ค้นหาเจอ : เพิ่มบรรทัด search_item(...) ใน search_items()
//  kw = คำค้นเพิ่มเติม (ใส่ทั้งไทยและอังกฤษ คั่นด้วยช่องว่าง) เพื่อให้พิมพ์ภาษาไหนก็เจอ
// =====================================================
require_once('lang.php');

function search_item($type, $title, $desc, $link, $kw = '', $img = '')
{
    return array('type' => $type, 'title' => $title, 'desc' => $desc, 'link' => $link, 'kw' => $kw, 'img' => $img);
}

// เลือกข้อความตามภาษาที่ใช้อยู่
function search_pick($th, $en)
{
    return lang() == 'th' ? $th : $en;
}

function search_items()
{
    $a = array();

    // ----- หน้าเว็บ -----
    $a[] = search_item('page', t('menu_home'), search_pick('หน้าแรก INTECH Solution ระบบอัตโนมัติและ IoT สำหรับโรงงาน', 'INTECH Solution home page: automation and IoT for plants'),
        'index.php', 'home หน้าแรก main intech อินเทค');
    $a[] = search_item('page', 'About Us', mb_strimwidth(t('about_p1'), 0, 160, '...', 'UTF-8'),
        'index.php#about', 'about เกี่ยวกับเรา เกี่ยวกับบริษัท company บริษัท ทีมงาน team วิศวกร');
    $a[] = search_item('page', t('menu_product'), t('prod_sub'),
        'class.product.php', 'product service ผลงาน บริการ สินค้า project portfolio');
    $a[] = search_item('page', t('menu_contact'), search_pick('ข้อมูลติดต่อ เบอร์โทร อีเมล และแผนที่บริษัท', 'Contact details, phone numbers, email and company map'),
        'class.contact1.php', 'contact ติดต่อ ติดต่อเรา เบอร์โทร โทร tel phone email อีเมล แผนที่ map ที่อยู่ address location ที่ตั้ง');

    // ----- บริการ -----
    $a[] = search_item('service', 'Automation Systems', t('auto_text'),
        'class.product.php#automation', 'automation ระบบอัตโนมัติ plc scada hmi control ควบคุม เครื่องจักร machine โรงงาน factory', 'img/auto.png');
    $a[] = search_item('service', 'IoT Solutions', t('iot_text'),
        'class.product.php#iot', 'iot internet of things dashboard monitoring เรียลไทม์ real-time พลังงาน energy data ข้อมูล', 'img/iot.png');
    $a[] = search_item('service', 'Engineering Services', t('eng_text'),
        'class.product.php#engineering', 'engineering วิศวกรรม ไฟฟ้า electrical solar โซลาร์ ติดตั้ง install design ออกแบบ consult ปรึกษา', 'img/eng.png');
    $a[] = search_item('service', 'PLC / SCADA', search_pick('ออกแบบ ติดตั้ง และดูแลระบบควบคุม PLC / SCADA', 'Design, installation and support of PLC / SCADA control systems'),
        'class.product.php#automation', 'plc scada hmi ตู้ควบคุม control panel โปรแกรม program', 'img/scada.jpg');

    // ----- ผลงาน -----
    $a[] = search_item('project', t('card_auto'), t('auto_head') . ' — ' . t('auto_li1'),
        'class.auto.php', 'extruder เอกซ์ทรูเดอร์ plc interlock alarm safety automation อัตโนมัติ', 'img/ex.jpg');
    $a[] = search_item('project', t('card_pell'), t('pell_desc'),
        'class.pell.php', 'pellet mill เครื่องอัดเม็ด อาหารสัตว์ feed heating ความร้อน cp vietnam เวียดนาม binh duong famsun', 'img/pe.jpg');
    $a[] = search_item('project', t('card_pelmil'), t('pelmil_desc'),
        'class.pelmil.php', 'pellet mill เครื่องอัดเม็ด อาหารสัตว์ feed grease จารบี lubricant หล่อลื่น cp vietnam เวียดนาม hanoi ktk', 'img/pe2.jpg');
    $a[] = search_item('project', t('card_solar'), t('solar_desc1') . ' ' . t('solar_desc2'),
        'class.solar.php', 'solar rooftop โซลาร์ โซลาเซลล์ แผงโซลาร์ แสงอาทิตย์ 10kw 10 kw ปากช่อง นครราชสีมา pak chong ค่าไฟ electricity monitoring', 'img/solar.jpg');
    $a[] = search_item('project', t('card_steam'), t('steam_desc'),
        'class.steam.php', 'steam ไอน้ำ pellet mill เครื่องอัดเม็ด อาหารสัตว์ feed smart pellet spm farm สีคิ้ว sikhio นครราชสีมา', 'img/st.jpg');
    $a[] = search_item('project', t('card_con'), t('con_desc'),
        'class.con.php', 'control ระบบควบคุม ไฟฟ้า electrical pellet mill เครื่องอัดเม็ด อาหารสัตว์ feed smart pellet spm farm สีคิ้ว sikhio นครราชสีมา', 'img/eng.png');

    // ----- ข้อมูลติดต่อ -----
    $a[] = search_item('contact', 'Technical Sale & Consultant', '083-063-0059 · thepnimit.intech@gmail.com',
        'class.contact1.php', 'technical sale consultant ฝ่ายขาย ที่ปรึกษา tel โทร 0830630059 083-063-0059 thepnimit email อีเมล');
    $a[] = search_item('contact', 'Engineering', '081-135-9147 · pongsit.intech@gmail.com',
        'class.contact1.php', 'engineering วิศวกร ฝ่ายวิศวกรรม tel โทร 0811359147 081-135-9147 pongsit email อีเมล');
    $a[] = search_item('contact', 'Facebook', search_pick('ติดตามเราบน Facebook', 'Follow us on Facebook'),
        'https://www.facebook.com/SolutionAndConsultant/', 'facebook fb เฟซบุ๊ก เฟสบุ๊ค social โซเชียล');

    return $a;
}

function search_norm($s)
{
    return mb_strtolower(strip_tags((string)$s), 'UTF-8');
}

function search_tokens($q)
{
    $q = search_norm(mb_substr(trim((string)$q), 0, 100, 'UTF-8'));
    $t = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY);
    return array_slice($t ? $t : array(), 0, 5);
}

// คืนผลลัพธ์เรียงตามความเกี่ยวข้อง (ทุกคำที่พิมพ์ต้องเจอในรายการ)
function site_search($q, $limit = 0)
{
    $tokens = search_tokens($q);
    if (!$tokens) { return array(); }

    $scored = array();
    foreach (search_items() as $i => $it)
    {
        $title = search_norm($it['title']);
        $desc  = search_norm($it['desc']);
        $kw    = search_norm($it['kw']);
        $kwNoDash = str_replace('-', '', $kw);
        $score = 0;

        foreach ($tokens as $tk)
        {
            $tkNoDash = str_replace('-', '', $tk);
            if (mb_strpos($title, $tk) !== false)
            {
                $score += mb_strpos($title, $tk) === 0 ? 15 : 10;
            }
            elseif (mb_strpos($kw, $tk) !== false || ($tkNoDash !== '' && mb_strpos($kwNoDash, $tkNoDash) !== false))
            {
                $score += 6;
            }
            elseif (mb_strpos($desc, $tk) !== false)
            {
                $score += 2;
            }
            else
            {
                continue 2;   // มีคำใดคำหนึ่งไม่เจอ → ข้ามรายการนี้
            }
        }
        $scored[] = array($score, $i, $it);
    }

    usort($scored, function ($x, $y) {
        return $y[0] <=> $x[0] ?: $x[1] <=> $y[1];
    });

    $out = array();
    foreach ($scored as $s) { $out[] = $s[2]; }
    return $limit > 0 ? array_slice($out, 0, $limit) : $out;
}

// เดาคำที่พิมพ์ผิด (ภาษาอังกฤษ) เช่น "solr" → "solar" คืนข้อความใหม่ หรือ '' ถ้าเดาไม่ได้
function search_did_you_mean($q)
{
    $tokens = search_tokens($q);
    if (!$tokens) { return ''; }

    $vocab = array();
    foreach (search_items() as $it)
    {
        preg_match_all('/[a-z0-9]{3,}/', search_norm($it['title'] . ' ' . $it['kw']), $m);
        foreach ($m[0] as $w) { $vocab[$w] = true; }
    }
    $vocab = array_keys($vocab);

    $changed = false;
    foreach ($tokens as $k => $tk)
    {
        if (!preg_match('/^[a-z0-9]{3,}$/', $tk)) { continue; }
        $hit = false;
        foreach ($vocab as $w) { if (strpos($w, $tk) !== false) { $hit = true; break; } }
        if ($hit) { continue; }

        $best = null; $bestD = strlen($tk) >= 6 ? 2 : 1;
        foreach ($vocab as $w)
        {
            $d = levenshtein($tk, $w);
            if ($d <= $bestD) { $best = $w; $bestD = $d; }
        }
        if ($best !== null) { $tokens[$k] = $best; $changed = true; }
    }

    $fixed = implode(' ', $tokens);
    return ($changed && site_search($fixed)) ? $fixed : '';
}

function search_type_label($type)
{
    return t('search_type_' . $type);
}
