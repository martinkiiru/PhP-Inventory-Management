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
if (isset($_POST['add_department'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
        $stmt->close();
    }
}

if (isset($_POST['delete_department'])) {
    $deleteId = intval($_POST['delete_department']);
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();
}

$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
?>

<h2>Department List</h2>

<form method="POST">
    Department Name: <input type="text" name="name" required><br><br>
    Description: <input type="text" name="description"><br><br>
    <button type="submit" name="add_department">Add Department</button>
</form>

<h3>Current Departments</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php if ($departments) while ($department = mysqli_fetch_assoc($departments)) { ?>
        <tr>
            <td><?php echo $department['id']; ?></td>
            <td><?php echo htmlspecialchars($department['name']); ?></td>
            <td><?php echo htmlspecialchars($department['description']); ?></td>
            <td>
                <a href="edit_department.php?id=<?php echo $department['id']; ?>">Edit</a>
                <form method="POST" style="display:inline; margin-left:8px;">
                    <input type="hidden" name="delete_department" value="<?php echo $department['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this department?');">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

</div>
