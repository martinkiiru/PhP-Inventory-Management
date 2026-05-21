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
// Total assets
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM assets"))['total'];

// Available
$available = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM assets WHERE status='Available'"))['total'];

// Assigned
$assigned = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM assets WHERE status='Assigned'"))['total'];

// Maintenance
$maintenance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM assets WHERE status='Under Maintenance' OR status='Maintenance'"))['total'];

// Retired
$retired = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM assets WHERE status='Retired'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Asset Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Asset Management System</span>
        <span class="navbar-text text-white me-3">
            Welcome, <?php echo $_SESSION['user']; ?>
        </span>
        <a href="view_assets.php" class="btn btn-secondary btn-sm me-1">Assets</a>
        <a href="employees.php" class="btn btn-secondary btn-sm me-1">Employees</a>
        <a href="departments.php" class="btn btn-secondary btn-sm me-1">Departments</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="p-4">
<h2 class="mb-4">Dashboard</h2>

<div class="container">
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Assets</h5>
                    <h3><?php echo $total; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Available</h5>
                    <h3><?php echo $available; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Assigned</h5>
                    <h3><?php echo $assigned; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5>Maintenance</h5>
                    <h3><?php echo $maintenance; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5>Retired</h5>
                    <h3><?php echo $retired; ?></h3>
                </div>
            </div>
        </div>

    </div>
</div>

<div style="margin-top:40px;">
    <h3 style="margin-bottom:20px;">Asset Status Overview</h3>
    <div style="max-width:800px; margin:0 auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        <canvas id="assetChart"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('assetChart').getContext('2d');
    const assetChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Available', 'Assigned', 'Maintenance', 'Retired'],
            datasets: [{
                label: 'Number of Assets',
                data: [<?php echo $available; ?>, <?php echo $assigned; ?>, <?php echo $maintenance; ?>, <?php echo $retired; ?>],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)',
                    'rgba(108, 117, 125, 0.7)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(108, 117, 125, 1)'
                ],
                borderWidth: 2,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        padding: 20,
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.7)',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    title: {
                        display: true,
                        text: 'Count',
                        font: { size: 13, weight: 'bold' }
                    }
                },
                x: {
                    ticks: {
                        font: { size: 12 }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>