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
$employees = mysqli_query($conn, "SELECT id, name FROM employees ORDER BY name");
$departments = mysqli_query($conn, "SELECT id, name FROM departments ORDER BY name");

// Get ID from URL
$id = $_GET['id'];

// Fetch existing data
$result = mysqli_query($conn, "SELECT * FROM assets WHERE id=$id");
$row = mysqli_fetch_assoc($result);
$assignment_type = isset($row['assignment_type']) && $row['assignment_type'] ? $row['assignment_type'] : 'Employee';

// Update data
if (isset($_POST['update'])) {

    $asset_id = $_POST['asset_id'];
    $asset_name = $_POST['asset_name'];
    $category = $_POST['category'];
    $serial_number = $_POST['serial_number'];
    $assigned_to = $_POST['assigned_to'];
    $assignment_type = $_POST['assignment_type'];
    $status = $_POST['status'];
    $location = $_POST['location'];

    $sql = "UPDATE assets SET 
        asset_id='$asset_id',
        asset_name='$asset_name',
        category='$category',
        serial_number='$serial_number',
        assigned_to='$assigned_to',
        assignment_type='$assignment_type',
        status='$status',
        location='$location'
        WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "Asset updated successfully!";
        header("Location: view_assets.php");
        exit();
    } else {
        echo "Error updating asset";
    }
}
?>

<h2>Edit Asset</h2>

<form method="POST">

    Asset ID: <input type="text" name="asset_id" value="<?php echo $row['asset_id']; ?>"><br><br>
    Asset Name: <input type="text" name="asset_name" value="<?php echo $row['asset_name']; ?>"><br><br>
    Category: <input type="text" name="category" value="<?php echo $row['category']; ?>"><br><br>
    Serial Number: <input type="text" name="serial_number" value="<?php echo $row['serial_number']; ?>"><br><br>
    Assignment Type:
    <select name="assignment_type" id="assignment_type">
        <option value="Employee" <?php if($assignment_type=="Employee") echo "selected"; ?>>Employee</option>
        <option value="Department" <?php if($assignment_type=="Department") echo "selected"; ?>>Department</option>
    </select><br><br>
    Assign To:
    <select name="assigned_to" id="assigned_to_select">
        <option value="">-- Select employee or department --</option>
        <?php $currentAssigned = $row['assigned_to']; $currentFound = false; ?>
        <?php if ($employees) while ($emp = mysqli_fetch_assoc($employees)) { ?>
            <option value="<?php echo htmlspecialchars($emp['name']); ?>" data-type="Employee" <?php if ($assignment_type == 'Employee' && $currentAssigned == $emp['name']) { echo 'selected'; $currentFound = true; } ?>><?php echo htmlspecialchars($emp['name']); ?></option>
        <?php } ?>
        <?php if ($departments) while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <option value="<?php echo htmlspecialchars($dept['name']); ?>" data-type="Department" <?php if ($assignment_type == 'Department' && $currentAssigned == $dept['name']) { echo 'selected'; $currentFound = true; } ?>><?php echo htmlspecialchars($dept['name']); ?></option>
        <?php } ?>
        <?php if ($currentAssigned && !$currentFound) { ?>
            <option value="<?php echo htmlspecialchars($currentAssigned); ?>" data-type="<?php echo htmlspecialchars($assignment_type); ?>" selected><?php echo htmlspecialchars($currentAssigned); ?></option>
        <?php } ?>
    </select><br><br>
    <small>Select from available employees or departments.</small><br><br>

    Status:
    <select name="status">
        <option <?php if($row['status']=="Available") echo "selected"; ?>>Available</option>
        <option <?php if($row['status']=="Assigned") echo "selected"; ?>>Assigned</option>
        <option <?php if($row['status']=="Under Maintenance") echo "selected"; ?>>Under Maintenance</option>
        <option <?php if($row['status']=="Retired") echo "selected"; ?>>Retired</option>
    </select><br><br>

    Location: <input type="text" name="location" value="<?php echo $row['location']; ?>"><br><br>

    <button type="submit" name="update">Update Asset</button>

</form>

<script>
function updateAssignmentOptions() {
    var type = document.getElementById('assignment_type').value;
    var select = document.getElementById('assigned_to_select');
    for (var i = 0; i < select.options.length; i++) {
        var option = select.options[i];
        if (!option.dataset.type) continue;
        option.hidden = option.dataset.type !== type;
    }
}
document.getElementById('assignment_type').addEventListener('change', updateAssignmentOptions);
window.addEventListener('DOMContentLoaded', updateAssignmentOptions);
</script>

</div>