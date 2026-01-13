<?php
$conn = mysqli_connect("localhost", "root", "", "PU");

$result = mysqli_query($conn, "SELECT * FROM record ORDER BY id ASC");

echo "<table border='1'>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Action</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
            <td>    <a href='edit.php?id={$row['id']}'>Edit</a>
</td>
          </tr>";
}

echo "</table>";
?>
