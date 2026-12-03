<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class auto
{
    function def()
    {
        project_page(array(
            'title'    => t('card_auto'),
            'category' => 'Automation',
            'cat_link' => 'class.product.php#automation',
            'cover'    => 'img/sys.png',
            'subhead'  => t('auto_head'),
            'list'     => array(t('auto_li1'), t('auto_li2'), t('auto_li3'), t('auto_li4')),
            'gallery'  => array('img/yi.jpg', 'img/ti.png'),
        ));
    }
}

$page = new auto();
$page->def();
