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
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('Employee ID is required');
}

$id = intval($_GET['id']);

// Load employee data
$stmt = $conn->prepare("SELECT id, name, email, department FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

if (!$employee) {
    die('Employee not found');
}

$departments = mysqli_query($conn, "SELECT id, name FROM departments ORDER BY name");

if (isset($_POST['update_employee'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    if ($name === '') {
        $error = 'Name cannot be empty';
    } else {
        $stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $department, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: employees.php");
        exit();
    }
}
?>

<h2>Edit Employee</h2>

<?php if (!empty($error)) { ?>
    <div style="color:red;margin-bottom:10px;"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>"><br><br>
    Department:
    <select name="department">
        <option value="">-- None --</option>
        <?php if ($departments) while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <option value="<?php echo htmlspecialchars($dept['name']); ?>" <?php if ($employee['department'] === $dept['name']) echo 'selected'; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
        <?php } ?>
    </select><br><br>
    <button type="submit" name="update_employee">Save Changes</button>
</form>

</div>
