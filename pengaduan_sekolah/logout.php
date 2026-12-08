<?php require 'config.php';
$_SESSION = [];
session_destroy();
go('index.php');
