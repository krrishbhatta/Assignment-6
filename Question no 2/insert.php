<?php
$conn = mysqli_connect("localhost", "root", "", "Company");

if (isset($_POST['submit'])) {
    mysqli_query($conn,
      "INSERT INTO employees VALUES(
       '{$_POST['id']}','{$_POST['name']}',
       '{$_POST['dept']}','{$_POST['salary']}')");
}
?>

<form method="post">
ID: <input type="number" name="id"><br>
Name: <input type="text" name="name"><br>
Dept: <input type="text" name="dept"><br>
Salary: <input type="number" name="salary"><br>
<input type="submit" name="submit">
</form>
