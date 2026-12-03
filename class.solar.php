<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class solar
{
    function def()
    {
        project_page(array(
            'title'     => t('card_solar'),
            'category'  => 'Engineering',
            'cat_link'  => 'class.product.php#engineering',
            'cover'     => 'img/solar.jpg',
            'desc'      => array(t('solar_desc1')),
            'highlight' => t('solar_desc2'),
            'gallery'   => array('img/solar1.jpg', 'img/solar2.jpg', 'img/solar3.jpg'),
        ));
    }
}

$page = new solar();
$page->def();
