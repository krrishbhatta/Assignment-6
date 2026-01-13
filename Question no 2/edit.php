<?
mysqli_query($conn,
"UPDATE employees SET name='$name', department='$dept', salary='$salary'
 WHERE emp_id=$id");
