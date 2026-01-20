<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form - Internship Portal</title>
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
            <h1><i class="fas fa-paper-plane"></i> Application Form</h1>
            <p>Apply for <?= ucfirst($type ?? 'opportunity') ?> at <?= (isset($company) && is_array($company)) ? $company['name'] : 'Company' ?></p>
        </div>

        <!-- Error/Success Messages -->
        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger">
                <h4><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h4>
                <ul>
                    <?php foreach (session()->get('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->get('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?= session()->get('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->get('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= session()->get('success') ?>
            </div>
        <?php endif; ?>

        <div class="application-form-container">
            <!-- Opportunity Details -->
            <div class="opportunity-summary">
                <h3><i class="fas fa-briefcase"></i> Opportunity Details</h3>
                <div class="summary-card">
                    <div class="summary-header">
                        <h4><?= (isset($internship) && is_array($internship) ? $internship['title'] : (isset($job) && is_array($job) ? $job['title'] : 'Position Title')) ?></h4>
                        <span class="company-name"><?= (isset($company) && is_array($company)) ? $company['name'] : 'Company Name' ?></span>
                    </div>
                    <div class="summary-body">
                        <p><strong>Type:</strong> <?= ucfirst($type ?? 'unknown') ?></p>
                        <p><strong>Company:</strong> <?= (isset($company) && is_array($company)) ? $company['name'] : 'Company Name' ?></p>
                        <p><strong>Location:</strong> <?= (isset($company) && is_array($company)) ? ($company['location'] ?? 'Location') : 'Location' ?></p>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <form method="post" action="<?= base_url('student/submitApplication') ?>" class="application-form">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="<?= $type ?>">
                <input type="hidden" name="opportunity_id" value="<?= $opportunity_id ?>">

                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" 
                                   value="<?= session()->get('user_name') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?= session()->get('user_email') ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="location">Current Location *</label>
                            <input type="text" id="location" name="location" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-graduation-cap"></i> Education</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="university">University/Institution *</label>
                            <input type="text" id="university" name="university" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="degree">Degree/Major *</label>
                            <input type="text" id="degree" name="degree" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="graduation_year">Expected Graduation Year *</label>
                            <select id="graduation_year" name="graduation_year" class="form-control" required>
                                <option value="">Select Year</option>
                                <?php for($year = date('Y'); $year <= date('Y') + 5; $year++): ?>
                                    <option value="<?= $year ?>"><?= $year ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="gpa">GPA (Optional)</label>
                            <input type="text" id="gpa" name="gpa" class="form-control" placeholder="e.g., 3.8">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-tools"></i> Professional Information</h3>
                    
                    <div class="form-group">
                        <label for="skills">Skills & Expertise *</label>
                        <textarea id="skills" name="skills" class="form-control" rows="3" required
                                  placeholder="List your relevant skills (e.g., Programming languages, software, technical skills, soft skills)"></textarea>
                        <small class="form-help">Separate skills with commas</small>
                    </div>

                    <div class="form-group">
                        <label for="experience">Work Experience (Optional)</label>
                        <textarea id="experience" name="experience" class="form-control" rows="4"
                                  placeholder="Describe your relevant work experience, internships, or projects"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="availability">Availability *</label>
                            <select id="availability" name="availability" class="form-control" required>
                                <option value="">Select Availability</option>
                                <option value="immediate">Immediate</option>
                                <option value="1_month">Within 1 month</option>
                                <option value="3_months">Within 3 months</option>
                                <option value="6_months">Within 6 months</option>
                                <option value="specific_date">Specific Date</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="expected_salary">Expected Salary (Optional)</label>
                            <input type="text" id="expected_salary" name="expected_salary" class="form-control" 
                                   placeholder="e.g., $15/hour or $3000/month">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('student/dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Application
                    </button>
                </div>
            </form>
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

        // Form validation
        document.querySelector('.application-form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>

    <style>
        .application-form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .opportunity-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
        }

        .opportunity-summary h3 {
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .summary-card {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 20px;
            backdrop-filter: blur(10px);
        }

        .summary-header h4 {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
        }

        .company-name {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .summary-body {
            margin-top: 15px;
        }

        .summary-body p {
            margin: 5px 0;
            opacity: 0.9;
        }

        .application-form {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 40px;
        }

        .form-section h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.2rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.error {
            border-color: #e74c3c;
        }

        .form-help {
            display: block;
            margin-top: 5px;
            color: #6c757d;
            font-size: 0.875rem;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid #e1e5e9;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .application-form {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
                gap: 15px;
            }

            .form-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .alert-success {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }

        .alert h4 {
            margin: 0 0 10px 0;
            font-size: 1rem;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        .alert ul li {
            margin-bottom: 5px;
        }
    </style>
</body>
</html>
