<?php

include("config.php");

function sanitizeInput($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}

function formatName($name)
{
    return ucwords(strtolower($name));
}

function validateMatric($matric)
{

    return preg_match("/^[0-9]{10}$/", $matric);
}

function validateServices($services)
{
    return count($services) >= 2;
}

function generateBorrowID($matric, $category)
{
    $short = strtoupper(substr($category, 0, 4));
    return "LIB-" . $matric . "-" . $short;
}

function getBorrowStatus($days)
{
    if ($days < 1) {
        return "Invalid Borrow Duration";
    } elseif ($days <= 7) {
        return "Short-Term Borrowing Approved";
    } elseif ($days <= 14) {
        return "Standard Borrowing Approved";
    } else {
        return "Extended Borrowing Requires Librarian Approval";
    }
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $name           = sanitizeInput($_POST['name']           ?? '');
    $matric         = sanitizeInput($_POST['matric']         ?? '');
    $department     = sanitizeInput($_POST['department']     ?? '');
    $level          = sanitizeInput($_POST['level']          ?? '');
    $email          = sanitizeInput($_POST['email']          ?? '');
    $phone          = sanitizeInput($_POST['phone']          ?? '');
    $bookTitle      = sanitizeInput($_POST['booktitle']      ?? '');
    $bookCode       = sanitizeInput($_POST['bookcode']       ?? '');
    $bookCategory   = sanitizeInput($_POST['bookcategory']   ?? '');
    $borrowDuration = sanitizeInput($_POST['borrowduration'] ?? '');
    $pickupMode     = sanitizeInput($_POST['pickupmode']     ?? '');

    
    $services = isset($_POST['Services']) ? $_POST['Services'] : [];


    if (
        empty($name) || empty($matric) || empty($department) ||
        empty($level) || empty($email) || empty($phone) ||
        empty($bookTitle) || empty($bookCode) || empty($bookCategory) ||
        empty($borrowDuration) || empty($pickupMode)
    ) {
        die("Error: All fields are required.");
    }

    if (str_word_count($name) < 2) {
        die("Error: Full Name must contain at least two words.");
    }

    if (!validateMatric($matric)) {
        die("Error: Matric Number must be exactly 10 digits.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid Email Address.");
    }

    if (!preg_match("/^[0-9]+$/", $phone)) {
        die("Error: Phone Number must contain only numbers.");
    }

    if (strlen($phone) < 10 || strlen($phone) > 15) {
        die("Error: Invalid Phone Number Length.");
    }

    if (!validateServices($services)) {
        die("Error: Select at least two library services.");
    }


    $name        = formatName($name);
    $borrowID    = generateBorrowID($matric, $bookCategory);
    $status      = getBorrowStatus((int)$borrowDuration);
    $serviceList = implode(", ", $services);
    $sql = "INSERT INTO borrow_requests
(
    borrowID,
    name,
    matric,
    department,
    level,
    email,
    phone,
    bookTitle,
    bookCode,
    bookCategory,
    borrowDuration,
    pickupMode,
    services,
    status
)
VALUES
(
    '$borrowID',
    '$name',
    '$matric',
    '$department',
    '$level',
    '$email',
    '$phone',
    '$bookTitle',
    '$bookCode',
    '$bookCategory',
    '$borrowDuration',
    '$pickupMode',
    '$serviceList',
    '$status'
)";
if($conn->query($sql) === TRUE)
{
    
}
else
{
    die("Database Error: " . $conn->error);
}

echo '
<!DOCTYPE html>
<html>
<head>
    <title>Borrowing Summary</title>
    <link rel="stylesheet" href="request.css">
</head>
<body>
<div class="success-container">
';

echo "<h1>Borrowing Request Submitted Successfully</h1>";
       echo '
<div class="nav-menu">
    <a href="index.html">Home</a>
    <a href="search.php">Search Record</a>
    <a href="update.php">Update Record</a>
    <a href="delete.php">Delete Record</a>
</div>
';
        echo "<hr>";
        echo "<h2>Borrowing Summary</h2>";
        echo "<strong>Student Full Name:</strong> $name <br><br>";
        echo "<strong>Matric Number:</strong> $matric <br><br>";
        echo "<strong>Department:</strong> $department <br><br>";
        echo "<strong>Level:</strong> $level <br><br>";
        echo "<strong>Email:</strong> $email <br><br>";
        echo "<strong>Phone Number:</strong> $phone <br><br>";
        echo "<strong>Book Title:</strong> $bookTitle <br><br>";
        echo "<strong>Book Code:</strong> $bookCode <br><br>";
        echo "<strong>Book Category:</strong> $bookCategory <br><br>";
        echo "<strong>Borrow Duration:</strong> $borrowDuration Days <br><br>";
        echo "<strong>Pickup Mode:</strong> $pickupMode <br><br>";
        echo "<strong>Selected Services:</strong> $serviceList <br><br>";
        echo "<strong>Total Services:</strong> " . count($services) . "<br><br>";
        echo "<strong>Borrow ID:</strong> $borrowID <br><br>";
        echo "<strong>Borrowing Status:</strong> $status <br><br>";
        echo "<h3>Personalized Message</h3>";
        echo "Dear $name, your request for <strong>$bookTitle</strong> has been received
              successfully. Please keep your Borrow ID (<strong>$borrowID</strong>)
              for future search, update, or delete operations.";
              echo '
              </div>
              </body>
               </html>
                  ';
    } 

?>
