<?php
// db.php
$conn = mysqli_connect("localhost", "root", "", "UserSystem");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
