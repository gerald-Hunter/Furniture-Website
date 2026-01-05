<?php 
//might create a session variable anywhere, so you can store them for me in the database
session_start(); //for login details
# connect to database
# Joining the php to the database
const DB_HOST = "127.0.0.1"; // or localhost
const DB_USER = "root";
const DB_PWD = "";
const DB_NAME = "auth_sample";

$dbConn = mysqli_connect(DB_HOST, DB_USER, DB_PWD, DB_NAME);

# echo !empty($dbConn) ? "connection successful" : "could not connect to the database"; // for testing connection

$randomNum = rand(0, 9999999);
$now = date("d-m-Y h:i:s");
$errors = [];
