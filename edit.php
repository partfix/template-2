<?php
include 'conn.php';

$id     = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM /* YOUR TABLE */ WHERE idNum='$id'");
$row    = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $campus = $_POST['campus'];
    $fname  = $_POST['fname'];
    $lname  = $_POST['lname'];
    $amount = $_POST['amount'];

    // UPDATE LOGIC HERE
    mysqli_query($conn, "UPDATE /* YOUR TABLE */ SET 
        campus='$campus',
        studFName='$fname',
        studLName='$lname',
        amountPaid='$amount'
        WHERE idNum='$id'
    ");

    header("Location: studRegistration.php");
}
?>

<h2>Edit Student</h2>

<form method="POST">
    Campus: <select name="campus">
        <!-- ADD YOUR CAMPUS OPTIONS HERE -->
        <option value="">-- Select Campus --</option>
        <option value="Campus 1">Campus 1</option>
        <option value="Campus 2">Campus 2</option>
    </select><br><br>

    First Name: <input type="text" name="fname" value="<?php echo $row['studFName']; ?>"><br><br>
    Last Name:  <input type="text" name="lname" value="<?php echo $row['studLName']; ?>"><br><br>
    Amount:     <input type="text" name="amount" value="<?php echo $row['amountPaid']; ?>"><br><br>

    <button name="update">Update</button>
</form>

<br>
<a href="studRegistration.php">Back</a>
