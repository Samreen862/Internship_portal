<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Internship - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/modern-style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-building"></i> Internship Portal
        </div>
        <ul class="navbar-nav">
            <li class="user-dropdown">
                <div class="user-info" onclick="toggleDropdown()">
                    <div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div>
                    <span>Welcome, <?= session()->get('user_name') ?></span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="userDropdown" class="dropdown-menu">
                    <a href="<?= base_url('company/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                    <a href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <!-- Success/Error Messages -->
        <?php if (session()->get('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= session()->get('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->get('error')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= session()->get('error') ?>
            </div>
        <?php endif; ?>

        <div class="main-content">
            <div class="section-header">
                <h1><i class="fas fa-edit"></i> Edit Internship</h1>
                <p class="section-subtitle">Update your internship posting details</p>
            </div>

            <div class="post-form">
                <div class="form-card">
                    <div class="form-header">
                        <i class="fas fa-building"></i>
                        <h2>Edit Internship: <?= $internship['title'] ?></h2>
                    </div>
                    <form action="<?= base_url('company/updateInternship/' . $internship['id']) ?>" method="post">
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label class="form-label">Internship Title</label>
                                <input type="text" name="title" class="form-control" required value="<?= $internship['title'] ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="5" required placeholder="Describe the role, responsibilities, and what the candidate will learn..."><?= $internship['description'] ?></textarea>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label class="form-label">Requirements</label>
                                <textarea name="requirements" class="form-control" rows="4" required placeholder="List the skills, qualifications, and experience required..."><?= $internship['requirements'] ?></textarea>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="<?= base_url('company/dashboard') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Internship
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
            event.stopPropagation();
        }
        
        function closeDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.remove('show');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const userDropdown = document.querySelector('.user-dropdown');
            
            if (!userDropdown.contains(event.target)) {
                closeDropdown();
            }
        });
    </script>
</body>
</html>
