<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $company['name'] ?? 'Company Details' ?> - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/modern-style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-graduation-cap"></i> Internship Portal
        </div>
        <ul class="navbar-nav">
            <li class="user-dropdown">
                <div class="user-info" onclick="toggleDropdown()">
                    <div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div>
                    <span>Welcome, <?= session()->get('user_name') ?></span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="userDropdown" class="dropdown-menu">
                    <a href="<?= base_url('student/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                    <a href="<?= base_url('student/companies') ?>"><i class="fas fa-building"></i> Companies</a>
                    <hr>
                    <a href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-building"></i> Company Details</h1>
            <p>Learn more about this company and their opportunities</p>
        </div>

        <?php if (session()->get('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= session()->get('success') ?>
            </div>
        <?php endif; ?>

        <div class="company-detail-card">
            <div class="company-detail-header">
                <div class="company-logo-xl">
                    <i class="fas fa-building"></i>
                </div>
                <div class="company-detail-info">
                    <h2><?= $company['name'] ?? 'Company Name' ?></h2>
                    <p class="company-industry"><?= $company['industry'] ?? 'Technology' ?></p>
                    <div class="company-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?= $company['location'] ?? 'Location' ?></span>
                        <span><i class="fas fa-globe"></i> <?= $company['website'] ?? 'Website' ?></span>
                    </div>
                </div>
            </div>
            
            <div class="company-detail-body">
                <div class="company-description-full">
                    <h3><i class="fas fa-info-circle"></i> About Company</h3>
                    <p><?= $company['description'] ?? 'A great company to work with! They offer excellent opportunities for students and professionals.' ?></p>
                </div>
            </div>
        </div>

        <!-- Opportunities Section -->
        <div class="opportunities-section">
            <h2><i class="fas fa-briefcase"></i> Available Opportunities</h2>
            
            <!-- Internships -->
            <?php if (!empty($internships)): ?>
                <div class="opportunity-group">
                    <h3><i class="fas fa-graduation-cap"></i> Internships</h3>
                    <div class="opportunities-grid">
                        <?php foreach ($internships as $internship): ?>
                            <div class="opportunity-card">
                                <div class="opportunity-header">
                                    <h4><?= $internship['title'] ?></h4>
                                </div>
                                <div class="opportunity-body">
                                    <p><?= substr($internship['description'], 0, 120) ?>...</p>
                                    <div class="opportunity-meta">
                                        <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y', strtotime($internship['created_at'] ?? 'now')) ?></span>
                                    </div>
                                </div>
                                <div class="opportunity-actions">
                                    <a href="<?= base_url('student/apply/internship/' . $internship['id']) ?>" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Apply Now
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Jobs -->
            <?php if (!empty($jobs)): ?>
                <div class="opportunity-group">
                    <h3><i class="fas fa-briefcase"></i> Jobs</h3>
                    <div class="opportunities-grid">
                        <?php foreach ($jobs as $job): ?>
                            <div class="opportunity-card">
                                <div class="opportunity-header">
                                    <h4><?= $job['title'] ?></h4>
                                </div>
                                <div class="opportunity-body">
                                    <p><?= substr($job['description'], 0, 120) ?>...</p>
                                    <div class="opportunity-meta">
                                        <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y', strtotime($job['created_at'] ?? 'now')) ?></span>
                                    </div>
                                </div>
                                <div class="opportunity-actions">
                                    <a href="<?= base_url('student/apply/job/' . $job['id']) ?>" class="btn btn-success">
                                        <i class="fas fa-paper-plane"></i> Apply Now
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($internships) && empty($jobs)): ?>
                <div class="empty-state">
                    <i class="fas fa-briefcase"></i>
                    <h3>No Opportunities Available</h3>
                    <p>This company hasn't posted any internships or jobs yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="page-actions">
            <a href="<?= base_url('student/dashboard') ?>" class="btn btn-primary">
                <i class="fas fa-home"></i> Dashboard
            </a>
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
