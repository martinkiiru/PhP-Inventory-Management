<div style="width:200px; height:100vh; background:linear-gradient(135deg, #2c3e50 0%, #34495e 100%); padding:0; float:left; position:fixed; left:0; top:0; overflow-y:auto; box-shadow:2px 0 8px rgba(0,0,0,0.2);">
    <div style="padding:30px 20px 20px 20px; border-bottom:2px solid rgba(255,255,255,0.1);">
        <h3 style="color:white; margin:0 0 5px 0; font-size:20px; font-weight:bold;">Asset System</h3>
        <p style="color:rgba(255,255,255,0.6); margin:0; font-size:12px;">Management</p>
    </div>
    
    <nav style="padding:20px 0;">
        <a href="dashboard.php" style="display:block; color:white; text-decoration:none; padding:15px 20px; margin:5px 10px; border-radius:6px; transition:all 0.3s ease; font-weight:500;">
            📊 Dashboard
        </a>
        <a href="add_asset.php" style="display:block; color:white; text-decoration:none; padding:15px 20px; margin:5px 10px; border-radius:6px; transition:all 0.3s ease; font-weight:500;">
            ➕ Add Asset
        </a>
        <a href="view_assets.php" style="display:block; color:white; text-decoration:none; padding:15px 20px; margin:5px 10px; border-radius:6px; transition:all 0.3s ease; font-weight:500;">
            📋 View Assets
        </a>
        <a href="employees.php" style="display:block; color:white; text-decoration:none; padding:15px 20px; margin:5px 10px; border-radius:6px; transition:all 0.3s ease; font-weight:500;">
            👥 Employees
        </a>
        <a href="departments.php" style="display:block; color:white; text-decoration:none; padding:15px 20px; margin:5px 10px; border-radius:6px; transition:all 0.3s ease; font-weight:500;">
            🏢 Departments
        </a>
    </nav>
    
    <div style="padding:20px; border-top:2px solid rgba(255,255,255,0.1); margin-top:20px;">
        <a href="logout.php" style="display:block; color:#ff6b6b; text-decoration:none; padding:12px 15px; text-align:center; background:rgba(255,107,107,0.1); border-radius:6px; font-weight:600; transition:all 0.3s ease;">
            🚪 Logout
        </a>
    </div>
</div>

<style>
    a {
        transition: all 0.3s ease !important;
    }
    
    [href="dashboard.php"],
    [href="add_asset.php"],
    [href="view_assets.php"],
    [href="employees.php"],
    [href="departments.php"] {
        color: white !important;
    }
    
    [href="dashboard.php"]:hover,
    [href="add_asset.php"]:hover,
    [href="view_assets.php"]:hover,
    [href="employees.php"]:hover,
    [href="departments.php"]:hover {
        background: rgba(255, 255, 255, 0.15) !important;
        padding-left: 25px !important;
    }
    
    [href="logout.php"]:hover {
        background: rgba(255, 107, 107, 0.2) !important;
        color: #ff8787 !important;
    }
</style>