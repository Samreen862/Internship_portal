<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/modern-style.css') ?>">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Internship Portal</div>
        <ul class="navbar-nav">
            <li><a href="<?= base_url('auth/register') ?>">Register</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card fade-in" style="max-width: 400px; margin: 2rem auto;">
            <div class="card-header">
                <h1 class="card-title">Login</h1>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <form action="<?= base_url('auth/processLogin') ?>" method="post">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                </form>
                <p style="text-align: center; margin-top: 1rem;">
                    Don't have an account? <a href="<?= base_url('auth/register') ?>">Register here</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>