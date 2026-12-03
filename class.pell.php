<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class pell
{
    function def()
    {
        project_page(array(
            'title'    => t('card_pell'),
            'category' => 'Automation',
            'cat_link' => 'class.product.php#automation',
            'cover'    => 'img/111.png',
            'desc'     => array(t('pell_desc')),
            'client'   => 'FAMSUN CO., LTD',
            'gallery'  => array('img/112.jpg', 'img/silo.jpg', 'img/113.jpg'),
        ));
    }
}

$page = new pell();
$page->def();
