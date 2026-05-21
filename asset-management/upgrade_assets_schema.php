<?php
include('config/db.php');

$columnCheck = mysqli_query($conn, "SHOW COLUMNS FROM assets LIKE 'assignment_type'");

if (!$columnCheck) {
    die('Error checking table schema: ' . mysqli_error($conn));
}

if (mysqli_num_rows($columnCheck) === 0) {
    $alter = "ALTER TABLE assets ADD COLUMN assignment_type VARCHAR(50) NOT NULL DEFAULT 'Employee'";
    if (mysqli_query($conn, $alter)) {
        echo "Schema updated: assignment_type column added successfully.<br>";
    } else {
        die('Error updating schema: ' . mysqli_error($conn));
    }
} else {
    echo "Schema already up-to-date: assignment_type column exists.<br>";
}

// Create employees table if it does not exist
$createEmployees = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    department VARCHAR(100) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

if (!mysqli_query($conn, $createEmployees)) {
    die('Error creating employees table: ' . mysqli_error($conn));
}

echo "Schema check: employees table exists.<br>";

// Create departments table if it does not exist
$createDepartments = "CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

if (!mysqli_query($conn, $createDepartments)) {
    die('Error creating departments table: ' . mysqli_error($conn));
}

echo "Schema check: departments table exists.<br>";

mysqli_close($conn);
?>