<?php 
session_start();
unset($_SESSION['walletid']);
unset($_SESSION['fnam']);
header("Location: ../");
?>