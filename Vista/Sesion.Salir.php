<?php 
include_once __DIR__ . '/../Cruda/Core.Init.php';
session_destroy(); 
header("Location: index.php");
?>
