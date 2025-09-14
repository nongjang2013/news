<?php	
	$user    = 'root';
	$pass    = 'usbw';
	$host    = 'localhost';
	$db_name = 'newsdb';

	$db = new mysqli("$host", "$user", "$pass","$db_name");
	
	if ($db->connect_error) {
     die('Could not connect: ' . mysqli_connect_error());
	}
	
	$sql = 'SET CHARACTER SET utf8';
	$db->query("$sql");
	
	$sql ="SET collation_connection = 'utf8mb4_unicode_ci'";
	$db->query("$sql");
?>