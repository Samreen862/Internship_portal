<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar h2 { font-size: 24px; }
        .navbar a { color: white; margin-left: 30px; text-decoration: none; }
        .navbar a:hover { color: #3498db; }
        .container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { color: #2c3e50; font-size: 14px; margin-bottom: 10px; }
        .stat-card .number { font-size: 32px; color: #3498db; font-weight: bold; }
        .menu { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .menu h3 { margin-bottom: 20px; color: #2c3e50; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; }
        .menu-item { background: #3498db; color: white; padding: 15px; text-align: center; border-radius: 5px; text-decoration: none; cursor: pointer; transition: background 0.3s; }
        .menu-item:hover { background: #2980b9; }
        .message { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Admin Panel</h2>
        <div>
            <span>Welcome, <?= session()->get('user_name'); ?></span>
            <a href="/internship_portal/index.php/admin/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="message success"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="message error"><?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <h1 style="margin-bottom: 20px; color: #2c3e50;">Dashboard</h1>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="number"><?= $total_students; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Companies</h3>
                <div class="number"><?= $total_companies; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Internships</h3>
                <div class="number"><?= $total_internships; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Jobs</h3>
                <div class="number"><?= $total_jobs; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Applications</h3>
                <div class="number"><?= $total_applications; ?></div>
            </div>
        </div>

        <div class="menu">
            <h3>Management</h3>
            <div class="menu-grid">
                <a href="/internship_portal/index.php/admin/students" class="menu-item">Manage Students</a>
                <a href="/internship_portal/index.php/admin/companies" class="menu-item">Manage Companies</a>
                <a href="/internship_portal/index.php/admin/internships" class="menu-item">Manage Internships</a>
                <a href="/internship_portal/index.php/admin/jobs" class="menu-item">Manage Jobs</a>
                <a href="/internship_portal/index.php/admin/applications" class="menu-item">View Applications</a>
            </div>
        </div>
    </div>
</body>
</html>
