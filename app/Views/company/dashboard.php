<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Internship Portal</title>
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
                    <a href="#" onclick="showSection('profile')"><i class="fas fa-user"></i> My Profile</a>
                    <a href="#" onclick="showSection('applications')"><i class="fas fa-users"></i> Applications</a>
                    <hr>
                    <a href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-building"></i> Company Profile</h3>
            </div>
            <ul class="sidebar-menu">
                <li class="active" onclick="showSection('overview')">
                    <i class="fas fa-home"></i> Overview
                </li>
                <li onclick="showSection('post-opportunities')">
                    <i class="fas fa-plus-circle"></i> Post Opportunities
                </li>
                <li onclick="showSection('manage-opportunities')">
                    <i class="fas fa-briefcase"></i> Manage Postings
                </li>
                <li onclick="showSection('applications')">
                    <i class="fas fa-users"></i> Applications
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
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
            
            <?php if (session()->get('info')): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <?= session()->get('info') ?>
                </div>
            <?php endif; ?>
            
            <!-- Overview Section -->
            <div id="overview" class="content-section active">
                <!-- Section Header -->
                <div class="section-header">
                    <h1><i class="fas fa-chart-line"></i> Company Dashboard</h1>
                    <p class="section-subtitle">Manage your internship and job postings effectively</p>
                </div>

                <!-- Stats Grid like Student Dashboard -->
                <div class="stats-grid">
                    <div class="stat-card primary" onclick="showSectionWithCategory('manage-opportunities', 'internships')">
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($internships) ?></h3>
                            <p>Active Internships</p>
                        </div>
                        <div class="stat-overlay">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                    <div class="stat-card" onclick="showSectionWithCategory('manage-opportunities', 'jobs')">
                        <div class="stat-icon">
                            <span style="font-size: 32px; font-weight: bold;">📋</span>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($jobs) ?></h3>
                            <p>Active Jobs</p>
                        </div>
                        <div class="stat-overlay">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                    <div class="stat-card warning" onclick="showSection('applications')">
                        <div class="stat-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($applications) ?></h3>
                            <p>Total Applications</p>
                        </div>
                        <div class="stat-overlay">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions like Student Dashboard -->
                <div class="quick-actions">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="#" onclick="showSection('post-opportunities')" class="action-btn primary">
                            <i class="fas fa-plus"></i>
                            <span>Post New Opportunity</span>
                        </a>
                        <a href="#" onclick="showSection('applications')" class="action-btn primary">
                            <i class="fas fa-users"></i>
                            <span>Review Applications</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Post Opportunities Section -->
            <div id="post-opportunities" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-plus-circle"></i> Post New Opportunity</h1>
                    <p class="section-subtitle">Create new internship or job postings to attract talented candidates</p>
                </div>

                <!-- Unified Post Form -->
                <div class="post-form">
                    <div class="form-card">
                        <div class="form-header">
                            <i class="fas fa-briefcase"></i>
                            <h2>Post New Opportunity</h2>
                        </div>
                        <form action="<?= base_url('company/postOpportunity') ?>" method="post">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Opportunity Type</label>
                                    <select name="type" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="internship">Internship</option>
                                        <option value="job">Job</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" required placeholder="e.g., Software Development Intern or Junior Developer">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group full-width">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4" required placeholder="Describe the role, responsibilities, and what the candidate will learn..."></textarea>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group full-width">
                                    <label class="form-label">Requirements</label>
                                    <textarea name="requirements" class="form-control" rows="3" required placeholder="List the skills, qualifications, and experience required..."></textarea>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Post Opportunity
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Manage Opportunities Section -->
            <div id="manage-opportunities" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-briefcase"></i> Manage Opportunities</h1>
                    <p class="section-subtitle">View and manage your posted internships and jobs</p>
                </div>

                <!-- Category Tabs -->
                <div class="category-tabs">
                    <div class="tab-buttons">
                        <button class="tab-btn active" onclick="showCategory('all')">All Opportunities</button>
                        <button class="tab-btn" onclick="showCategory('internships')">Internships Only</button>
                        <button class="tab-btn" onclick="showCategory('jobs')">Jobs Only</button>
                    </div>
                </div>

                <!-- All Opportunities -->
                <div id="all-opportunities" class="category-content active">
                    <!-- Internships -->
                    <div class="opportunities-section">
                        <div class="section-title">
                            <h2><i class="fas fa-building"></i> My Internships</h2>
                            <span class="section-count"><?= count($internships) ?> posted</span>
                        </div>

                        <?php if (empty($internships)): ?>
                            <div class="empty-state">
                                <i class="fas fa-building"></i>
                                <h3>No internships posted</h3>
                                <p>You haven't posted any internships yet.</p>
                                <a href="#" onclick="showSection('post-opportunities')" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Post Your First Internship
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="manage-grid">
                                <?php foreach ($internships as $internship): ?>
                                    <div class="manage-card">
                                        <div class="card-header">
                                            <div class="card-badge internship">Internship</div>
                                            <h3 class="card-title"><?= $internship['title'] ?></h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-description">
                                                <p><strong>Description:</strong> <?= substr($internship['description'], 0, 100) ?>...</p>
                                                <p><strong>Requirements:</strong> <?= substr($internship['requirements'], 0, 100) ?>...</p>
                                            </div>
                                            <div class="card-meta">
                                                <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Jobs -->
                    <div class="opportunities-section">
                        <div class="section-title">
                            <h2><i class="fas fa-briefcase"></i> My Jobs</h2>
                            <span class="section-count"><?= count($jobs) ?> posted</span>
                        </div>

                        <?php if (empty($jobs)): ?>
                            <div class="empty-state">
                                <i class="fas fa-briefcase"></i>
                                <h3>No jobs posted</h3>
                                <p>You haven't posted any jobs yet.</p>
                                <a href="#" onclick="showSection('post-opportunities')" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Post Your First Job
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="manage-grid">
                                <?php foreach ($jobs as $job): ?>
                                    <div class="manage-card">
                                        <div class="card-header">
                                            <div class="card-badge job">Job</div>
                                            <h3 class="card-title"><?= $job['title'] ?></h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-description">
                                                <p><strong>Description:</strong> <?= substr($job['description'], 0, 100) ?>...</p>
                                                <p><strong>Requirements:</strong> <?= substr($job['requirements'], 0, 100) ?>...</p>
                                            </div>
                                            <div class="card-meta">
                                                <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y', strtotime($job['created_at'] ?? 'now')) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Internships Only -->
                <div id="internships-only" class="category-content">
                    <div class="opportunities-section">
                        <div class="section-title">
                            <h2><i class="fas fa-building"></i> My Internships</h2>
                            <span class="section-count"><?= count($internships) ?> posted</span>
                        </div>

                        <?php if (empty($internships)): ?>
                            <div class="empty-state">
                                <i class="fas fa-building"></i>
                                <h3>No internships posted</h3>
                                <p>You haven't posted any internships yet.</p>
                                <a href="#" onclick="showSection('post-opportunities')" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Post Your First Internship
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="manage-grid">
                                <?php foreach ($internships as $internship): ?>
                                    <div class="manage-card">
                                        <div class="card-header">
                                            <div class="card-badge internship">Internship</div>
                                            <h3 class="card-title"><?= $internship['title'] ?></h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-description">
                                                <p><strong>Description:</strong> <?= substr($internship['description'], 0, 100) ?>...</p>
                                                <p><strong>Requirements:</strong> <?= substr($internship['requirements'], 0, 100) ?>...</p>
                                            </div>
                                            <div class="card-meta">
                                                <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Jobs Only -->
                <div id="jobs-only" class="category-content">
                    <div class="opportunities-section">
                        <div class="section-title">
                            <h2><i class="fas fa-briefcase"></i> My Jobs</h2>
                            <span class="section-count"><?= count($jobs) ?> posted</span>
                        </div>

                        <?php if (empty($jobs)): ?>
                            <div class="empty-state">
                                <i class="fas fa-briefcase"></i>
                                <h3>No jobs posted</h3>
                                <p>You haven't posted any jobs yet.</p>
                                <a href="#" onclick="showSection('post-opportunities')" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Post Your First Job
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="manage-grid">
                                <?php foreach ($jobs as $job): ?>
                                    <div class="manage-card">
                                        <div class="card-header">
                                            <div class="card-badge job">Job</div>
                                            <h3 class="card-title"><?= $job['title'] ?></h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-description">
                                                <p><strong>Description:</strong> <?= substr($job['description'], 0, 100) ?>...</p>
                                                <p><strong>Requirements:</strong> <?= substr($job['requirements'], 0, 100) ?>...</p>
                                            </div>
                                            <div class="card-meta">
                                                <span><i class="fas fa-calendar"></i> Posted: <?= date('M d, Y', strtotime($job['created_at'] ?? 'now')) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Applications Section -->
            <div id="applications" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-users"></i> Applications Received</h1>
                    <p class="section-subtitle">Review and manage applications for your opportunities</p>
                </div>

                <?php if (empty($applications)): ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h3>No applications yet</h3>
                        <p>No one has applied to your opportunities yet. Keep posting to attract candidates!</p>
                        <a href="#" onclick="showSection('post-opportunities')" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Post More Opportunities
                        </a>
                    </div>
                <?php else: ?>
                    <div class="applications-container">
                        <div class="applications-summary">
                            <div class="summary-stat">
                                <h3><?= count(array_filter($applications, fn($app) => $app['status'] === 'pending')) ?></h3>
                                <p>Pending Review</p>
                            </div>
                            <div class="summary-stat">
                                <h3><?= count(array_filter($applications, fn($app) => $app['status'] === 'accepted')) ?></h3>
                                <p>Accepted</p>
                            </div>
                            <div class="summary-stat">
                                <p>Rejected</p>
                            </div>
                        </div>

                        <div class="applications-list">
                            <style>
                                .applications-list {
                                    display: flex;
                                    flex-direction: column;
                                    gap: 1rem;
                                }
                                .application-row {
                                    background: white;
                                    border: 1px solid #e9ecef;
                                    border-radius: 8px;
                                    padding: 1rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: space-between;
                                    transition: all 0.3s ease;
                                }
                                .application-row:hover {
                                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                                    transform: translateY(-1px);
                                }
                                .application-info-row {
                                    display: flex;
                                    align-items: center;
                                    gap: 1rem;
                                    flex: 1;
                                }
                                .application-avatar {
                                    width: 35px;
                                    height: 35px;
                                    border-radius: 50%;
                                    background: linear-gradient(135deg, #7066C6, #5a52a0);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-weight: 600;
                                    font-size: 0.875rem;
                                    box-shadow: 0 2px 4px rgba(112, 102, 198, 0.2);
                                    border: 2px solid white;
                                }
                                .application-details-row {
                                    flex: 1;
                                }
                                .application-name {
                                    font-weight: 600;
                                    color: #212529;
                                    margin-bottom: 0.25rem;
                                }
                                .application-meta {
                                    font-size: 0.875rem;
                                    color: #6c757d;
                                    display: flex;
                                    gap: 1rem;
                                }
                                .application-actions-row {
                                    display: flex;
                                    gap: 0.5rem;
                                    align-items: center;
                                }
                                .application-details {
                                    background: #f8f9fa;
                                    padding: 1rem;
                                    border-radius: 8px;
                                    margin-top: 1rem;
                                    display: none;
                                }
                                .detail-row {
                                    display: flex;
                                    justify-content: space-between;
                                    margin-bottom: 0.5rem;
                                    padding-bottom: 0.5rem;
                                    border-bottom: 1px solid #e9ecef;
                                }
                                .detail-row:last-child {
                                    border-bottom: none;
                                    margin-bottom: 0;
                                    padding-bottom: 0;
                                }
                                .detail-label {
                                    font-weight: 600;
                                    color: #495057;
                                }
                                .detail-value {
                                    color: #212529;
                                    text-align: right;
                                    max-width: 60%;
                                }
                                .view-details-btn {
                                    background: linear-gradient(135deg, #7066C6, #5a52a0);
                                    color: white;
                                    border: none;
                                    padding: 0.5rem 1rem;
                                    border-radius: 6px;
                                    cursor: pointer;
                                    font-size: 0.875rem;
                                    transition: all 0.3s ease;
                                }
                                .view-details-btn:hover {
                                    transform: translateY(-1px);
                                    box-shadow: 0 4px 12px rgba(112, 102, 198, 0.3);
                                }
                                .no-details {
                                    color: #6c757d;
                                    font-style: italic;
                                    font-size: 0.875rem;
                                    margin-top: 0.5rem;
                                }
                                .btn-sm {
                                    padding: 0.375rem 0.75rem;
                                    font-size: 0.875rem;
                                    border-radius: 4px;
                                    border: none;
                                    cursor: pointer;
                                    transition: all 0.3s ease;
                                }
                                .btn-success {
                                    background: #28a745;
                                    color: white;
                                }
                                .btn-danger {
                                    background: #dc3545;
                                    color: white;
                                }
                                .btn-secondary {
                                    background: #6c757d;
                                    color: white;
                                }
                                .btn-sm:hover {
                                    transform: translateY(-1px);
                                    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                                }
                                .application-type {
                                    font-size: 0.75rem;
                                    color: #6c757d;
                                    margin-bottom: 0.25rem;
                                }
                                .application-id {
                                    font-size: 0.75rem;
                                    color: #7066C6;
                                    font-weight: 600;
                                    background: rgba(112, 102, 198, 0.1);
                                    padding: 2px 6px;
                                    border-radius: 4px;
                                    display: inline-block;
                                }
                            </style>
                            <?php foreach ($applications as $app): ?>
                                <div class="application-row">
                                    <div class="application-info-row">
                                        <div class="application-avatar"><?= substr($app['student_name'] ?? 'Student ' . $app['student_id'], 0, 2) ?></div>
                                        <div class="application-details-row">
                                            <h4 class="application-name"><?= $app['student_name'] ?? 'Student ' . $app['student_id'] ?></h4>
                                            <p class="application-meta">
                                                <span><?= $app['student_email'] ?? 'N/A' ?></span>
                                                <span><?= date('M d, Y', strtotime($app['created_at'] ?? 'now')) ?></span>
                                            </p>
                                            <div class="application-type">
                                                <i class="fas fa-<?= isset($app['internship_id']) ? 'building' : 'briefcase' ?>"></i>
                                                <?= isset($app['internship_id']) ? 'Internship' : 'Job' ?> Application
                                            </div>
                                            <div class="application-id">#<?= $app['id'] ?></div>
                                        </div>
                                    </div>
                                    <div class="application-actions-row">
                                        <?php if ($app['status'] === 'pending'): ?>
                                            <a href="<?= base_url('company/updateApplicationStatus/' . $app['id'] . '/accepted') ?>" class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Accept
                                            </a>
                                            <a href="<?= base_url('company/updateApplicationStatus/' . $app['id'] . '/rejected') ?>" class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
                                        <?php else: ?>
                                            <span class="status-text">Status: <?= ucfirst($app['status']) ?></span>
                                        <?php endif; ?>
                                        <button onclick="confirmDeleteApplication(<?= $app['id'] ?>, '<?= $app['student_name'] ?? 'Student ' . $app['student_id'] ?>')" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                        <button class="view-details-btn" onclick="toggleDetails(<?= $app['id'] ?>)">
                                            <i class="fas fa-eye"></i> Details
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Detailed Application Information (Hidden by default) -->
                                <div class="application-details" id="details-<?= $app['id'] ?>" style="display: none;">
                                    <h4 style="margin-bottom: 1rem; color: #7066C6;"><i class="fas fa-info-circle"></i> Application Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Application ID:</span>
                                        <span class="detail-value">#<?= $app['id'] ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Student ID:</span>
                                        <span class="detail-value"><?= $app['student_id'] ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Application Type:</span>
                                        <span class="detail-value"><?= isset($app['internship_id']) ? 'Internship' : 'Job' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Status:</span>
                                        <span class="detail-value"><?= ucfirst($app['status']) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Applied Date:</span>
                                        <span class="detail-value"><?= date('M d, Y H:i', strtotime($app['created_at'] ?? 'now')) ?></span>
                                    </div>
                                    
                                    <?php 
                                    // Get detailed application data
                                    $applicationModel = new \App\Models\ApplicationModel();
                                    $details = $applicationModel->getApplicationDetails($app['id']);
                                    ?>
                                    
                                    <?php if ($details): ?>
                                    <h4 style="margin: 1.5rem 0 1rem 0; color: #7066C6;"><i class="fas fa-user"></i> Personal Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Full Name:</span>
                                        <span class="detail-value"><?= $details->full_name ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Email:</span>
                                        <span class="detail-value"><?= $details->email ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Phone:</span>
                                        <span class="detail-value"><?= $details->phone ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Location:</span>
                                        <span class="detail-value"><?= $details->location ?? 'N/A' ?></span>
                                    </div>
                                    
                                    <h4 style="margin: 1.5rem 0 1rem 0; color: #7066C6;"><i class="fas fa-graduation-cap"></i> Education</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">University:</span>
                                        <span class="detail-value"><?= $details->university ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Degree:</span>
                                        <span class="detail-value"><?= $details->degree ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Graduation Year:</span>
                                        <span class="detail-value"><?= $details->graduation_year ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">GPA:</span>
                                        <span class="detail-value"><?= $details->gpa ?: 'Not specified' ?></span>
                                    </div>
                                    
                                    <h4 style="margin: 1.5rem 0 1rem 0; color: #7066C6;"><i class="fas fa-tools"></i> Professional Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Skills:</span>
                                        <span class="detail-value"><?= $details->skills ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Experience:</span>
                                        <span class="detail-value"><?= $details->experience ?: 'No experience specified' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Availability:</span>
                                        <span class="detail-value"><?= $details->availability ?? 'N/A' ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Expected Salary:</span>
                                        <span class="detail-value"><?= $details->expected_salary ?: 'Not specified' ?></span>
                                    </div>
                                    <?php else: ?>
                                    <div class="no-details">
                                        <i class="fas fa-info-circle"></i> 
                                        No detailed application data available for this application.
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <script>
                            function toggleDetails(applicationId) {
                                const detailsDiv = document.getElementById('details-' + applicationId);
                                const button = event.target;
                                
                                if (detailsDiv.style.display === 'none') {
                                    detailsDiv.style.display = 'block';
                                    button.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Application Details';
                                } else {
                                    detailsDiv.style.display = 'none';
                                    button.innerHTML = '<i class="fas fa-eye"></i> View Application Details';
                                }
                            }
                        </script>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Analytics Section -->
            <div id="analytics" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-chart-bar"></i> Analytics</h1>
                    <p class="section-subtitle">Insights into your recruitment performance</p>
                </div>

                <div class="analytics-grid">
                    <div class="analytics-card">
                        <div class="analytics-header">
                            <i class="fas fa-eye"></i>
                            <h3>Opportunity Views</h3>
                        </div>
                        <div class="analytics-content">
                            <div class="metric">
                                <span class="metric-value">--</span>
                                <span class="metric-label">Total Views</span>
                            </div>
                        </div>
                    </div>

                    <div class="analytics-card">
                        <div class="analytics-header">
                            <i class="fas fa-paper-plane"></i>
                            <h3>Applications</h3>
                        </div>
                        <div class="analytics-content">
                            <div class="metric">
                                <span class="metric-value"><?= count($applications) ?></span>
                                <span class="metric-label">Total Applications</span>
                            </div>
                        </div>
                    </div>

                    <div class="analytics-card">
                        <div class="analytics-header">
                            <i class="fas fa-percentage"></i>
                            <h3>Conversion Rate</h3>
                        </div>
                        <div class="analytics-content">
                            <div class="metric">
                                <span class="metric-value">--</span>
                                <span class="metric-label">Applications per View</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));

            // Remove active class from menu items
            const menuItems = document.querySelectorAll('.sidebar-menu li');
            menuItems.forEach(item => item.classList.remove('active'));

            // Show selected section
            document.getElementById(sectionId).classList.add('active');

            // Add active class to corresponding menu item
            menuItems.forEach(item => {
                if (item.getAttribute('onclick') && item.getAttribute('onclick').includes(sectionId)) {
                    item.classList.add('active');
                }
            });
            
            // Close dropdown when navigating
            closeDropdown();
        }

        function showSectionWithCategory(sectionId, category) {
            // First show the section
            showSection(sectionId);
            
            // Then show the specific category
            if (category === 'internships' || category === 'jobs' || category === 'all') {
                showCategory(category);
            }
        }

        function showCategory(categoryType) {
            // Hide all category content
            const categoryContents = document.querySelectorAll('.category-content');
            categoryContents.forEach(content => content.classList.remove('active'));

            // Remove active class from tab buttons
            const tabBtns = document.querySelectorAll('.category-tabs .tab-btn');
            tabBtns.forEach(btn => btn.classList.remove('active'));

            // Show selected category
            if (categoryType === 'all') {
                document.getElementById('all-opportunities').classList.add('active');
                tabBtns[0].classList.add('active');
            } else if (categoryType === 'internships') {
                document.getElementById('internships-only').classList.add('active');
                tabBtns[1].classList.add('active');
            } else if (categoryType === 'jobs') {
                document.getElementById('jobs-only').classList.add('active');
                tabBtns[2].classList.add('active');
            }
        }
        
        function showPostTab(tabType) {
            // Hide all post forms
            const forms = document.querySelectorAll('.post-form');
            forms.forEach(form => form.classList.remove('active'));

            // Remove active class from tab buttons
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => btn.classList.remove('active'));

            // Show selected form
            document.getElementById(tabType + '-form').classList.add('active');

            // Add active class to clicked tab
            event.target.classList.add('active');
        }
        
        function confirmDelete(type, id, title) {
            if (confirm('Are you sure you want to delete this ' + type + ' "' + title + '"?\n\nThis action cannot be undone.')) {
                if (type === 'internship') {
                    window.location.href = '<?= base_url('company/deleteInternship') ?>/' + id;
                } else if (type === 'job') {
                    window.location.href = '<?= base_url('company/deleteJob') ?>/' + id;
                }
            }
        }
        
        function confirmDeleteApplication(applicationId, studentName) {
            if (confirm('Are you sure you want to delete the application from "' + studentName + '"?\n\nThis action cannot be undone and will remove all application details.')) {
                window.location.href = '<?= base_url('company/deleteApplication') ?>/' + applicationId;
            }
        }
        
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