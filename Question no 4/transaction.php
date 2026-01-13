<?php
// Connect to existing Company database
$conn = mysqli_connect("localhost", "root", "", "Company");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Turn off auto-commit to start transaction
mysqli_autocommit($conn, FALSE);

try {
    // Step 1: Insert first employee
    $sql1 = "INSERT INTO employees(emp_id, name, department, salary) 
             VALUES(101, 'Alice', 'HR', 50000)";
    mysqli_query($conn, $sql1);

    // Step 2: Insert second employee with same ID (will cause error)
    $sql2 = "INSERT INTO employees(emp_id, name, department, salary) 
             VALUES(101, 'Bob', 'IT', 60000)";
    mysqli_query($conn, $sql2);

    // Commit transaction if both queries succeed
    mysqli_commit($conn);
    echo "Transaction Successful!";

} catch (Exception $e) {
    // Rollback transaction if any query fails
    mysqli_rollback($conn);
    echo "Transaction Rolled Back due to an error!";
}

// Close connection
mysqli_close($conn);
?>
