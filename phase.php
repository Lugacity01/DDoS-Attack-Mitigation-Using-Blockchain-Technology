<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Phase</title>
</head>
<body>
	<h4>Please write this down because you may need it. Keep it safe!</h4>
	<?php
include 'dbcon.php';
$ph = null;
for ($i=1; $i <= 6; $i++) { 
	$sql = $con->query("SELECT * FROM phases ORDER BY rand() LIMIT 1");
	if ($sql->num_rows > 0) {
		$row = $sql->fetch_assoc();
		$id = $row['id'];
		$phase = $row['phase'];
		$ph .= $phase . " ";
		// code...
		echo("<input style='width: 5em; height: 2em;' type='text' readonly value='$phase'>");
	}

}
$walletid = $_GET['hubjs'];
if ($walletid != "") {
	// code...
	$check = $con->query("SELECT * FROM user_phase WHERE walletid = '$walletid'");
	if ($check->num_rows == 0) {
		// code...
		$query = $con->query("INSERT INTO user_phase (walletid, phase) VALUES ('$walletid', '$ph')");
	}
	else {
		echo "<script>window.location.href = 'login.php';</script>";
	}
}
// echo $ph;

?><br><br>
<button onclick="direct()">Continue</button>
<script type="text/javascript">
	function direct() {
		window.location.href = 'login.php';
	}
</script>
</body>
</html>