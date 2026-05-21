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
    die('Department ID is required');
}

$id = intval($_GET['id']);

// Load department data
$stmt = $conn->prepare("SELECT id, name, description FROM departments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$department = $result->fetch_assoc();
$stmt->close();

if (!$department) {
    die('Department not found');
}

if (isset($_POST['update_department'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name === '') {
        $error = 'Department name cannot be empty';
    } else {
        $stmt = $conn->prepare("UPDATE departments SET name = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $description, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: departments.php");
        exit();
    }
}
?>

<h2>Edit Department</h2>

<?php if (!empty($error)) { ?>
    <div style="color:red;margin-bottom:10px;"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>

<form method="POST">
    Department Name: <input type="text" name="name" value="<?php echo htmlspecialchars($department['name']); ?>" required><br><br>
    Description: <input type="text" name="description" value="<?php echo htmlspecialchars($department['description']); ?>"><br><br>
    <button type="submit" name="update_department">Save Changes</button>
</form>

</div>
