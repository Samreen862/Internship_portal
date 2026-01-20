<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?= ucfirst($type) ?> - Internship Portal</title>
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
                    <hr>
                    <a href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-paper-plane"></i> Apply for <?= ucfirst($type) ?></h1>
            <p>Submit your application to <?= $company['name'] ?? 'the company' ?></p>
            <div class="breadcrumb">
                <a href="<?= base_url('student/dashboard') ?>"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </div>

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

        <div class="application-form-container">
            <div class="opportunity-summary">
                <h3><i class="fas fa-briefcase"></i> <?= ucfirst($type) ?> Details</h3>
                <div class="summary-card">
                    <div class="summary-header">
                        <h4><?= $opportunity['title'] ?></h4>
                        <span class="opportunity-type-badge"><?= ucfirst($type) ?></span>
                    </div>
                    <div class="summary-body">
                        <p><strong>Company:</strong> <?= $company['name'] ?? 'Not specified' ?></p>
                        <p><strong>Description:</strong> <?= substr($opportunity['description'] ?? 'No description available', 0, 200) ?>...</p>
                        <p><strong>Requirements:</strong> <?= substr($opportunity['requirements'] ?? 'No specific requirements', 0, 200) ?>...</p>
                    </div>
                </div>
            </div>

            <div class="application-form-section">
                <h3><i class="fas fa-edit"></i> Application Form</h3>
                
                <form action="<?= base_url('student/submitApplication') ?>" method="post" class="application-form">
                    <input type="hidden" name="type" value="<?= $type ?>">
                    <input type="hidden" name="opportunity_id" value="<?= $opportunity['id'] ?>">
                    <input type="hidden" name="company_id" value="<?= $company['id'] ?? '' ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name"><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" id="full_name" name="full_name" value="<?= session()->get('user_name') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                            <input type="email" id="email" name="email" value="<?= session()->get('user_email') ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone"></i> Phone Number *</label>
                            <input type="tel" id="phone" name="phone" placeholder="+1234567890" required>
                        </div>
                        <div class="form-group">
                            <label for="education"><i class="fas fa-graduation-cap"></i> Education Level *</label>
                            <select id="education" name="education" required>
                                <option value="">Select Education Level</option>
                                <option value="high_school">High School</option>
                                <option value="bachelors">Bachelor's Degree</option>
                                <option value="masters">Master's Degree</option>
                                <option value="phd">PhD</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="experience"><i class="fas fa-briefcase"></i> Work Experience</label>
                        <textarea id="experience" name="experience" rows="4" placeholder="Describe your relevant work experience..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="skills"><i class="fas fa-cogs"></i> Skills *</label>
                        <textarea id="skills" name="skills" rows="3" placeholder="List your relevant skills separated by commas..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="cover_letter"><i class="fas fa-file-alt"></i> Cover Letter *</label>
                        <textarea id="cover_letter" name="cover_letter" rows="6" placeholder="Write your cover letter explaining why you're interested in this position..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="availability"><i class="fas fa-calendar"></i> Availability *</label>
                        <select id="availability" name="availability" required>
                            <option value="">Select Availability</option>
                            <option value="immediate">Immediate</option>
                            <option value="1_week">1 Week</option>
                            <option value="2_weeks">2 Weeks</option>
                            <option value="1_month">1 Month</option>
                            <option value="2_months">2 Months</option>
                            <option value="3_months">3 Months</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="expected_salary"><i class="fas fa-dollar-sign"></i> Expected Salary (Optional)</label>
                        <input type="text" id="expected_salary" name="expected_salary" placeholder="e.g., $5000/month or Negotiable">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                        <a href="<?= base_url('student/dashboard') ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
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
