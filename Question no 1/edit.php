<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "PU");

// Check whether id is passed
if (!isset($_GET['id'])) {
    echo "Invalid Request";
    exit;
}

$id = $_GET['id'];

// Fetch record for editing
$result = mysqli_query($conn, "SELECT * FROM record WHERE id=$id");

if (mysqli_num_rows($result) == 0) {
    echo "Record Not Found";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Update record
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn,
        "UPDATE record 
         SET name='$name', email='$email', phone='$phone'
         WHERE id=$id");

    header("Location: display.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
</head>
<body>

<h2>Edit Customer Details</h2>

<form method="post">
    Name:<br>
    <input type="text" name="name"
           value="<?php echo $data['name']; ?>" required><br><br>

    Email:<br>
    <input type="email" name="email"
           value="<?php echo $data['email']; ?>" required><br><br>

    Phone:<br>
    <input type="text" name="phone"
           value="<?php echo $data['phone']; ?>" required><br><br>

    <input type="submit" name="update" value="Update">
</form>

</body>
</html>
