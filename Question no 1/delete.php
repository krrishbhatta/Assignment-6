<?php
$conn = mysqli_connect("localhost", "root", "", "PU");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM record WHERE id=$id");

    header("Location: display.php");
    exit;
}
?>
