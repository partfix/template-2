<?php
include 'conn.php';

$students = [];

if(isset($_POST['campus'])){
    $campus = $_POST['campus'];

    if($campus == ''){
        // FETCH ALL ATTENDED STUDENTS
        $result = mysqli_query($conn, "SELECT * FROM /* YOUR TABLE */ WHERE attended='Yes'");
    } else {
        // FETCH ATTENDED STUDENTS BY CAMPUS
        $result = mysqli_query($conn, "SELECT * FROM /* YOUR TABLE */ WHERE attended='Yes' AND campus='$campus'");
    }

    while($row = mysqli_fetch_assoc($result)){
        $students[] = $row;
    }

    // PICK RANDOM WINNER
    if(count($students) > 0){
        $winner = $students[array_rand($students)];
    }
}
?>

<h2>Raffle</h2>

<form method="POST">
    Select Campus:<br>
    <!-- ADD YOUR CAMPUS CHECKBOXES HERE -->
    <input type="checkbox" name="campus" value=""> All<br>
    <input type="checkbox" name="campus" value="Campus 1"> Campus 1<br>
    <input type="checkbox" name="campus" value="Campus 2"> Campus 2<br><br>

    <button type="submit">Pick Winner</button>
</form>

<br>

<?php
// DISPLAY WINNER
if(isset($winner)){
    echo "<h3>CONGRATULATIONS!!!</h3>";
    echo "ID: "     . $winner['IdNum'] . "<br>";
    echo "Name: "   . $winner['studFName'] . " " . $winner['studLName'] . "<br>";
    echo "Campus: " . $winner['campus'] . "<br>";
} else if(isset($_POST['campus'])){
    echo "No attendees found.";
}
?>

<br>
<a href="index.php">Back to Menu</a>
