<?php
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Borrow Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Search Borrow Record</h1>

<form method="POST">
    <label>Enter Borrow ID</label><br>
    <input type="text" name="borrowID" required><br><br>

    <input type="submit" value="Search">
</form>

<hr>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $borrowID = trim($_POST['borrowID']);

    $sql = "SELECT * FROM borrow_requests WHERE borrowID = '$borrowID'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        echo "<h2>Borrow Record Found</h2>";

        echo "<strong>Name:</strong> " . $row['name'] . "<br><br>";
        echo "<strong>Matric:</strong> " . $row['matric'] . "<br><br>";
        echo "<strong>Department:</strong> " . $row['department'] . "<br><br>";
        echo "<strong>Book Title:</strong> " . $row['bookTitle'] . "<br><br>";
        echo "<strong>Borrow ID:</strong> " . $row['borrowID'] . "<br><br>";
        echo "<strong>Status:</strong> " . $row['status'] . "<br><br>";
    }
    else
    {
        echo "<h3>No record found for that Borrow ID.</h3>";
    }
}

$conn->close();

?>

</body>
</html>