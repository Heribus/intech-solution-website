<?php
// ส่งคำแนะนำการค้นหาเป็น JSON ให้กล่องค้นหาในเมนู — ใช้: search_api.php?q=solar
require_once('search_index.php');

header('Content-Type: application/json; charset=utf-8');

$q = isset($_GET['q']) ? (string)$_GET['q'] : '';
$items = array();
foreach (site_search($q, 6) as $it)
{
    $items[] = array(
        'title' => strip_tags($it['title']),
        'desc'  => mb_strimwidth(strip_tags($it['desc']), 0, 90, '...', 'UTF-8'),
        'link'  => $it['link'],
        'type'  => search_type_label($it['type']),
        'img'   => $it['img'],
    );
}

echo json_encode(array(
    'items'   => $items,
    'didyou' => $items ? '' : search_did_you_mean($q),
), JSON_UNESCAPED_UNICODE);
