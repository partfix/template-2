<?php
include 'conn.php';

// DEFAULT: FETCH ALL
$query = "SELECT * FROM /* YOUR TABLE */";

// IF FILTER IS APPLIED
if(isset($_POST['filter']) && $_POST['campus'] != ''){
    $campus = $_POST['campus'];
    $query  = "SELECT * FROM /* YOUR TABLE */ WHERE campus='$campus'";
}

$result = mysqli_query($conn, $query);
?>

<h2>Report By Campus</h2>

<form method="POST">
    Select Campus:
    <select name="campus">
        <!-- ADD YOUR CAMPUS OPTIONS HERE -->
        <option value="">All</option>
        <option value="Campus 1">Campus 1</option>
        <option value="Campus 2">Campus 2</option>
    </select>
    <button name="filter">Generate</button>
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Campus</th>
    <th>Amount</th>
    <th>Attended</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['IdNum']; ?></td>
    <td><?php echo $row['studFName'] . " " . $row['studLName']; ?></td>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['amountPaid']; ?></td>
    <td><?php echo $row['attended']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php">Back to Menu</a>
