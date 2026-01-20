<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Internship Portal - Admin</div>
        <ul class="navbar-nav">
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('auth/logout') ?>">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card fade-in" style="max-width: 600px; margin: 2rem auto;">
            <div class="card-header">
                <h1 class="card-title">Add New User</h1>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error">
                        <?php if (is_array(session()->getFlashdata('error'))): ?>
                            <ul>
                                <?php foreach (session()->getFlashdata('error') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <?= session()->getFlashdata('error') ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                <form action="<?= base_url('admin/processAddUser') ?>" method="post">
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter email address">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter password">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="student">Student</option>
                            <option value="company">Company</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div id="companyFields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label">Company Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the company"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add User</button>
                </form>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            document.getElementById('companyFields').style.display = this.value === 'company' ? 'block' : 'none';
        });
    </script>
</body>
</html>