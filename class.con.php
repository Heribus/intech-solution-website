<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class con
{
    function def()
    {
        project_page(array(
            'title'    => t('con_title'),
            'category' => 'Engineering',
            'cat_link' => 'class.product.php#engineering',
            'cover'    => 'img/b1.jpg',
            'desc'     => array(t('con_desc')),
            'gallery'  => array('img/scada.jpg', 'img/eng.png', 'img/b2.jpg'),
        ));
    }
}

$page = new con();
$page->def();
