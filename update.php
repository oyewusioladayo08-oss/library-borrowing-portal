<?php

include("config.php");

if(isset($_POST['update']))
{
    $borrowID = $_POST['borrowID'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $level = $_POST['level'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE borrow_requests
            SET
            name='$name',
            department='$department',
            level='$level',
            email='$email',
            phone='$phone'
            WHERE borrowID='$borrowID'";

    if($conn->query($sql) === TRUE)
    {
        echo "<h2>Record Updated Successfully</h2>";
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
    <title>Update Borrow Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Update Borrow Record</h1>

<form method="POST">

    <label>Borrow ID</label><br>
    <input type="text" name="borrowID" required><br><br>

    <label>Student Full Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Department</label><br>
    <input type="text" name="department" required><br><br>

    <label>Level</label><br>
    <input type="text" name="level" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone Number</label><br>
    <input type="text" name="phone" required><br><br>

    <input type="submit" name="update" value="Update Record">

</form>

</body>
</html>
