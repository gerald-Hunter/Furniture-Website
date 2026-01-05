<?php
session_start();

unset($_SESSION['sa_app_user']);
$_SESSION['authMsg'] = "you have been successfully logged out";
header("Location: auth.php");
