<?php
$con = mysqli_connect("localhost", "root", "", "softchain");
if (!$con) {
	echo "<script>alert('DATABASE ERROR: Database not connected!')</script>";
	exit();
}
?>