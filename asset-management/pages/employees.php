<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include('../config/db.php');

include('sidebar.php');
?>

<div style="margin-left:220px; padding:20px;">

<?php
if (isset($_POST['add_employee'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $department);
        $stmt->execute();
        $stmt->close();
    }
}

if (isset($_POST['delete_employee'])) {
    $deleteId = intval($_POST['delete_employee']);
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();
}

$employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY name");
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
?>

<h2>Employee List</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email"><br><br>
    Department:
    <select name="department">
        <option value="">-- Select Department --</option>
        <?php if ($departments) while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <option value="<?php echo htmlspecialchars($dept['name']); ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
        <?php } ?>
    </select><br><br>
    <button type="submit" name="add_employee">Add Employee</button>
</form>

<h3>Current Employees</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Action</th>
    </tr>
    <?php if ($employees) while ($employee = mysqli_fetch_assoc($employees)) { ?>
        <tr>
            <td><?php echo $employee['id']; ?></td>
            <td><?php echo htmlspecialchars($employee['name']); ?></td>
            <td><?php echo htmlspecialchars($employee['email']); ?></td>
            <td><?php echo htmlspecialchars($employee['department']); ?></td>
            <td>
                <a href="edit_employee.php?id=<?php echo $employee['id']; ?>">Edit</a>
                <form method="POST" style="display:inline; margin-left:8px;">
                    <input type="hidden" name="delete_employee" value="<?php echo $employee['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this employee?');">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

</div>
