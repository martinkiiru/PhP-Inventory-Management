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
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search != "") {
    $search = mysqli_real_escape_string($conn, $search);

    $query = "SELECT * FROM assets 
              WHERE asset_name LIKE '%$search%' 
              OR category LIKE '%$search%' 
              OR serial_number LIKE '%$search%' 
              OR assigned_to LIKE '%$search%' 
              OR assignment_type LIKE '%$search%' 
              OR status LIKE '%$search%'";
} else {
    $query = "SELECT * FROM assets";
}

$result = mysqli_query($conn, $query);

// Handle Excel export
if (isset($_GET['export']) && $_GET['export'] == '1') {
    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="assets_' . date('Y-m-d_His') . '.csv"');
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add header row
    fputcsv($output, array('ID', 'Asset ID', 'Name', 'Category', 'Serial Number', 'Assignment Type', 'Assigned To', 'Status', 'Location', 'Purchase Date', 'Warranty Expiry', 'Notes'));
    
    // Get all assets (ignore search for export all)
    $exportQuery = "SELECT id, asset_id, asset_name, category, serial_number, assignment_type, assigned_to, status, location, purchase_date, warranty_expiry, notes FROM assets";
    $exportResult = mysqli_query($conn, $exportQuery);
    
    // Add data rows
    while ($row = mysqli_fetch_assoc($exportResult)) {
        fputcsv($output, array(
            $row['id'],
            $row['asset_id'],
            $row['asset_name'],
            $row['category'],
            $row['serial_number'],
            $row['assignment_type'],
            $row['assigned_to'],
            $row['status'],
            $row['location'],
            $row['purchase_date'],
            $row['warranty_expiry'],
            $row['notes']
        ));
    }
    
    fclose($output);
    exit;
}
?>

<style>
    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-delete {
        background-color: #dc3545;
        color: white;
    }
    
    .btn-delete:hover {
        background-color: #c82333;
    }
    
    .btn-edit {
        background-color: #007bff;
        color: white;
        margin-right: 5px;
    }
    
    .btn-edit:hover {
        background-color: #0056b3;
    }
    
    .btn-qr {
        background-color: #6f42c1;
        color: white;
        margin-right: 5px;
    }
    
    .btn-qr:hover {
        background-color: #5a32a3;
    }
    
    .btn-add {
        background-color: #28a745;
        color: white;
        margin-bottom: 20px;
    }
    
    .btn-add:hover {
        background-color: #218838;
    }
    
    .search-form {
        margin-bottom: 20px;
    }
    
    .search-form input {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        width: 250px;
    }
    
    .search-form button {
        padding: 8px 16px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    
    .search-form button:hover {
        background-color: #0056b3;
    }
    
    .btn-export {
        background-color: #17a2b8;
        color: white;
        margin-left: 10px;
    }
    
    .btn-export:hover {
        background-color: #138496;
    }
</style>

<h2>All Assets</h2>

<div class="search-form">
    <form method="GET">
        <input type="text" name="search" placeholder="Search asset..." value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<a href="add_asset.php" class="btn btn-add">+ Add New Asset</a>
<a href="?export=1" class="btn btn-export">📥 Export to Excel</a>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Asset ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Serial</th>
        <th>Assignment</th>
        <th>Status</th>
        <th>Location</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['asset_id']; ?></td>
        <td><?php echo $row['asset_name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['serial_number']; ?></td>
        <td><?php echo isset($row['assignment_type']) && $row['assignment_type'] ? $row['assignment_type'] . ': ' . $row['assigned_to'] : $row['assigned_to']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['location']; ?></td>

        <td>
            <a href="edit_assets.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-edit">
               Edit
            </a>
            <a href="generate_qr.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-qr"
               title="Generate QR/Barcode">
               📱 QR
            </a>
            <a href="delete_asset.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-delete"
               onclick="return confirm('Are you sure you want to delete this asset?');">
               Delete
            </a>
        </td>
    </tr>

<?php } ?>

</table>

</div>