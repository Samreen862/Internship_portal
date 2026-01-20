<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/modern-style.css') ?>">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Internship Portal</div>
        <ul class="navbar-nav">
            <li><a href="<?= base_url('auth/login') ?>">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card fade-in" style="max-width: 500px; margin: 2rem auto;">
            <div class="card-header">
                <h1 class="card-title">Register</h1>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                <form action="<?= base_url('auth/processRegister') ?>" method="post">
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter password (min 6 characters)">
                        <small style="color: var(--text-light); font-size: 0.8rem;">Minimum 6 characters</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="Confirm your password">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="student">Student</option>
                            <option value="company">Company</option>
                        </select>
                    </div>
                    <div id="companyFields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label">Company Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe your company"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
                </form>
                <p style="text-align: center; margin-top: 1rem;">
                    Already have an account? <a href="<?= base_url('auth/login') ?>">Login here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            if (this.value === 'company') {
                document.getElementById('companyFields').style.display = 'block';
            } else {
                document.getElementById('companyFields').style.display = 'none';
            }
        });
    </script>
</body>
</html>