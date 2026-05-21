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

if (isset($_POST['submit'])) {

    $asset_id = $_POST['asset_id'];
    $asset_name = $_POST['asset_name'];
    $category = $_POST['category'];
    $serial_number = $_POST['serial_number'];
    $assigned_to = $_POST['assigned_to'];
    $assignment_type = $_POST['assignment_type'];
    $purchase_date = $_POST['purchase_date'];
    $warranty_expiry = $_POST['warranty_expiry'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO assets 
    (asset_id, asset_name, category, serial_number, assigned_to, assignment_type, purchase_date, warranty_expiry, status, location, notes)
    VALUES 
    ('$asset_id', '$asset_name', '$category', '$serial_number', '$assigned_to', '$assignment_type', '$purchase_date', '$warranty_expiry', '$status', '$location', '$notes')";

    if (mysqli_query($conn, $sql)) {
        echo "Asset added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add New Asset</h2>

<form method="POST">

    Asset ID: <input type="text" name="asset_id"><br><br>
    Asset Name: <input type="text" name="asset_name"><br><br>
    Category: <input type="text" name="category"><br><br>
    Serial Number: <input type="text" name="serial_number"><br><br>
    Assignment Type:
    <select name="assignment_type" id="assignment_type">
        <option value="Employee">Employee</option>
        <option value="Department">Department</option>
    </select><br><br>
    Assign To:
    <select name="assigned_to" id="assigned_to_select">
        <option value="">-- Select employee or department --</option>
        <?php if ($employees) while ($emp = mysqli_fetch_assoc($employees)) { ?>
            <option value="<?php echo htmlspecialchars($emp['name']); ?>" data-type="Employee"><?php echo htmlspecialchars($emp['name']); ?></option>
        <?php } ?>
        <?php if ($departments) while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <option value="<?php echo htmlspecialchars($dept['name']); ?>" data-type="Department"><?php echo htmlspecialchars($dept['name']); ?></option>
        <?php } ?>
    </select><br><br>
    <small>Select an employee or a department from the list. Add employees or departments first if the list is empty.</small><br><br>

    Purchase Date: <input type="date" name="purchase_date"><br><br>
    Warranty Expiry: <input type="date" name="warranty_expiry"><br><br>

    Status:
    <select name="status">
        <option>Available</option>
        <option>Assigned</option>
        <option>Under Maintenance</option>
        <option>Retired</option>
    </select><br><br>

    Location: <input type="text" name="location"><br><br>

    Notes: <textarea name="notes"></textarea><br><br>

    <button type="submit" name="submit">Save Asset</button>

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