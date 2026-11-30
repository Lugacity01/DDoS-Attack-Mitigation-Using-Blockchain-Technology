<?php
include '../dbcon.php';
$id = $_GET['xyz'];
$sql = $con->query("UPDATE user SET stat = 1 WHERE walletid = '$id'");
if ($sql) {
    echo("<script>alert('Unblocked!'); window.location.href = 'users.php'</script>");
}
else {
    echo("<script>alert('Failed!'); window.location.href = 'users.php'</script>");
}
?>