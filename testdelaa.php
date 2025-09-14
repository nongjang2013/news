<?php
session_start();
    if(!$_SESSION['username']){
        header(Location: 'logout.php');
    }
    include "include/conn.php";
    $username = filter_input(INPUT_GET,'username');//เลขidหน้า
    $sql= "delete from tbl_user where username='$username'";
    $db->query($sql) ;
    header('Location: testlista.php')
?>