<?php 

session_start();

include 'db1.php';

session_destroy();

header("Location:login.php");


?>