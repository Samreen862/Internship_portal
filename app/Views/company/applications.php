<!DOCTYPE html>
<html>
<head>
    <title>Applications - Company Portal</title>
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
        .btn { padding: 8px 12px; margin-right: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 12px; }
        .btn-accept { background: #27ae60; color: white; }
        .btn-accept:hover { background: #229954; }
        .btn-reject { background: #e74c3c; color: white; }
        .btn-reject:hover { background: #c0392b; }
        .btn-download { background: #3498db; color: white; }
        .btn-download:hover { background: #2980b9; }
        .btn-delete { background: #95a5a6; color: white; }
        .btn-delete:hover { background: #7f8c8d; }
        .btn-back { background: #95a5a6; color: white; margin-bottom: 20px; }
        .btn-back:hover { background: #7f8c8d; }
        .status-pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .status-accepted { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .status-rejected { background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .message { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .empty { text-align: center; padding: 40px; color: #7f8c8d; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Applications</h2>
        <div>
            <span>Welcome, <?= session()->get('user_name'); ?></span>
            <a href="/company/dashboard">Dashboard</a>
            <a href="/company/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="message success"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="message error"><?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <a href="/company/dashboard" class="btn btn-back">← Back to Dashboard</a>

        <?php if (empty($applications)): ?>
            <div class="empty">
                <p>No applications received yet.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Student Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?= $app['id']; ?></td>
                            <td><?= $app['student_name']; ?></td>
                            <td><?= $app['student_email']; ?></td>
                            <td>
                                <span class="status-<?= strtolower($app['status']); ?>">
                                    <?= ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="/company/updateApplicationStatus/<?= $app['id']; ?>/accepted" class="btn btn-accept">Accept</a>
                                <a href="/company/updateApplicationStatus/<?= $app['id']; ?>/rejected" class="btn btn-reject">Reject</a>
                                <a href="/company/deleteApplication/<?= $app['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
