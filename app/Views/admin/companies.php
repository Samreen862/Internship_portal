<!DOCTYPE html>
<html>
<head>
    <title>Manage Companies</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { color: white; margin-left: 30px; text-decoration: none; }
        .navbar a:hover { color: #3498db; }
        .container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-top: 20px; }
        thead { background: #2c3e50; color: white; }
        th, td { padding: 12px 15px; text-align: left; }
        tbody tr:hover { background: #f5f5f5; }
        .btn { padding: 8px 12px; margin-right: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-edit { background: #3498db; color: white; }
        .btn-edit:hover { background: #2980b9; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-delete:hover { background: #c0392b; }
        .btn-back { background: #95a5a6; color: white; margin-bottom: 20px; }
        .btn-back:hover { background: #7f8c8d; }
        .message { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Manage Companies</h2>
        <div>
            <a href="/internship_portal/index.php/admin/dashboard">Dashboard</a>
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

        <a href="/internship_portal/index.php/admin/dashboard" class="btn btn-back">← Back to Dashboard</a>

        <table>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $counter = 1; ?>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= $counter++; ?></td>
                        <td><?= $company['name']; ?></td>
                        <td><?= $company['email']; ?></td>
                        <td>
                            <a href="/internship_portal/index.php/admin/deleteCompany/<?= $company['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
