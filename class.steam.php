<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class steam
{
    function def()
    {
        project_page(array(
            'title'    => t('steam_title'),
            'category' => 'Engineering',
            'cat_link' => 'class.product.php#engineering',
            'cover'    => 'img/a1.jpg',
            'desc'     => array(t('steam_desc')),
            'gallery'  => array('img/a2.jpg', 'img/a3.jpg', 'img/a4.jpg'),
        ));
    }
}

$page = new steam();
$page->def();
