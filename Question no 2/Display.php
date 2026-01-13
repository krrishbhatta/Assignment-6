<?php
$conn = mysqli_connect("localhost", "root", "", "Company");
$res = mysqli_query($conn, "SELECT * FROM employees");

echo "<table border=1>";
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
          <td>{$row['emp_id']}</td>
          <td>{$row['name']}</td>
          <td>{$row['department']}</td>
          <td>{$row['salary']}</td>
                      <td>
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
            <td>    <a href='edit.php?id={$row['id']}'>Edit</a>
</td>
          </tr>";
}
echo "</table>";
?>
