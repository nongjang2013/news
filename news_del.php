<?php
session_start();
    if(!$_SESSION['username']){
        header(Location: 'logout.php');
    }
    include "include/conn.php";
    $newsid = filter_input(INPUT_GET,'newsid');//เลขidหน้า
    $sql= "delete from news where newsid='$newsid'";
    $db->query($sql) ;
    header('Location: news_list.php')
?>