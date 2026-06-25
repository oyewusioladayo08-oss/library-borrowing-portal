<?php

include("config.php");

if(isset($_POST['delete']))
{
    $borrowID = $_POST['borrowID'];

    $sql = "DELETE FROM borrow_requests WHERE borrowID='$borrowID'";

    if($conn->query($sql) === TRUE)
    {
        if($conn->affected_rows > 0)
        {
            echo "<h2>Record Deleted Successfully</h2>";
        }
        else
        {
            echo "<h2>No Record Found With That Borrow ID</h2>";
        }
    }
    else
    {
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Borrow Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Delete Borrow Record</h1>

<form method="POST">

    <label>Borrow ID</label><br>
    <input type="text" name="borrowID" required><br><br>

    <input type="submit" name="delete" value="Delete Record">

</form>

</body>
</html>