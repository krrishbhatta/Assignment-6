<?php
$conn = mysqli_connect("localhost", "root", "", "PU");

if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO record (name, email, phone)
            VALUES ('$name', '$email', '$phone')";
    mysqli_query($conn, $sql);
    echo "Record Inserted Successfully";
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    <input type="submit" name="submit" value="Insert">
</form>
