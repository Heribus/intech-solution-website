<?php
require_once('project_layout.php');   // แม่แบบหน้ารายละเอียดผลงาน

class pelmil
{
    function def()
    {
        project_page(array(
            'title'    => t('card_pelmil'),
            'category' => 'Automation',
            'cat_link' => 'class.product.php#automation',
            'cover'    => 'img/iot-dashboard.jpg',
            'desc'     => array(t('pelmil_desc')),
            'client'   => 'KTK ELECTRIC AUTOMATION JOINT STOCK COMPANY VIETNAM',
            'gallery'  => array('img/electrical.jpg', 'img/114.jpg', 'img/115.jpg'),
        ));
    }
}

$page = new pelmil();
$page->def();
