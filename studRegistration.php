<?php
include 'conn.php';

if(isset($_POST['submit'])){
    $id     = $_POST['id'];
    $campus = $_POST['campus'];
    $fname  = $_POST['fname'];
    $lname  = $_POST['lname'];
    $amount = $_POST['amount'];

    // CHECK IF ID ALREADY EXISTS
    $check = mysqli_query($conn, "SELECT * FROM /* YOUR TABLE */ WHERE idNum='$id'");

    if(mysqli_num_rows($check) > 0){
        echo "Error: ID already registered!";
    } else {
        // INSERT LOGIC HERE
        $sql = "INSERT INTO /* YOUR TABLE */ VALUES ('$id','$campus','$fname','$lname','$amount','No')";

        if(mysqli_query($conn, $sql)){
            header("Location: studRegistration.php?success=1");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2>Student Registration</h2>

<?php if(isset($_GET['success'])){ echo "Registered Successfully!"; } ?>

<form method="POST">
    ID: <input type="text" name="id"><br><br>

    Campus: <select name="campus">
        <!-- ADD YOUR CAMPUS OPTIONS HERE -->
        <option value="">-- Select Campus --</option>
        <option value="Campus 1">Campus 1</option>
        <option value="Campus 2">Campus 2</option>
    </select><br><br>

    First Name: <input type="text" name="fname"><br><br>
    Last Name:  <input type="text" name="lname"><br><br>
    Amount:     <input type="text" name="amount"><br><br>

    <button type="submit" name="submit">Register</button>
</form>

<br>
<a href="index.php">Back to Menu</a>

<h3>Registered Students</h3>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Campus</th>
    <th>Amount</th>
    <th>Actions</th>
</tr>

<?php
// FETCH AND DISPLAY ALL STUDENTS
$result = mysqli_query($conn, "SELECT * FROM /* YOUR TABLE */");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['IdNum']; ?></td>
    <td><?php echo $row['studFName'] . " " . $row['studLName']; ?></td>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['amountPaid']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['IdNum']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['IdNum']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
