<?php
require_once('lang.php');   // ระบบสลับภาษา TH / EN

class projective{
    function def(){
        ?>
        <!DOCTYPE html>
        <html lang="<?= lang() ?>">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>CONTACT DETAILS</title>
            <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
            <link rel="icon" type="image/png" href="img/logo.png">
            <link rel="apple-touch-icon" href="img/logo.png">
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <?php require_once('class.menu.php')?>
            <div class = 'container'>
                <div class = 'row'>
                    <div class = 'col-12'>

                    </div>
                </div>
            </div>
            <footer class="footer"><?= t('footer') ?></footer>
        </body>
        </html>
        <?php
    }
}
$page = new projective();
$page->def();
?>