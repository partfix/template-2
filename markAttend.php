<?php
include 'conn.php';

$id = $_GET['id'];

// MARK STUDENT AS ATTENDED
mysqli_query($conn, "UPDATE /* YOUR TABLE */ SET attended='Yes' WHERE idNum='$id'");

header("Location: attendance.php");
?>
