<?php
include '../dbcon.php';
$id = $_GET['xyzz'];
$sql = $con->query("DELETE FROM coins WHERE id = '$id'");
if ($sql) {
    echo("<script>alert('Deleted!'); window.location.href = 'coins.php'</script>");
}
else {
    echo("<script>alert('Failed!'); window.location.href = 'coins.php'</script>");
}
?>