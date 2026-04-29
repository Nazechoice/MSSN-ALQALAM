<?php
include("auth_check.php");

if($_SESSION['user']['role'] !== 'admin'){
    die("Access Denied!");
}
?>