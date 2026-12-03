<?php
class logs
{
    
        function def(){
        $conn = new connect();
        $per_page = 50;
        $page = isset($_REQUEST['page']) ? (int)$_REQUEST['page'] : 1;
        if ($page < 1)$page = 1;

        $start_id = (($page - 1) *$per_page) + 1;
        $end_id = $page * $per_page;

    }
}
?>