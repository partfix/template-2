<?php
include 'conn.php';

$id = $_GET['id'];

// DELETE LOGIC HERE
mysqli_query($conn, "DELETE FROM /* YOUR TABLE */ WHERE IdNum='$id'");

header("Location: studRegistration.php");
?>
