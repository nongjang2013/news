<?php
    session_start(); 
    session_unset(); //รีรหัส
    session_destroy(); //ทำลาย
    header('Location: testlo.php');
?>