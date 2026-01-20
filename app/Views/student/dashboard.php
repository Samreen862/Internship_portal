<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Internship Portal</title>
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
                    <a href="#" onclick="showSection('profile')"><i class="fas fa-user"></i> My Profile</a>
                    <a href="#" onclick="showSection('applications')"><i class="fas fa-paper-plane"></i> My Applications</a>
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
                <h3><i class="fas fa-user"></i> Student Profile</h3>
            </div>
            <ul class="sidebar-menu">
                <li class="active" onclick="showSection('overview')">
                    <i class="fas fa-home"></i> Overview
                </li>
                <li onclick="showSection('companies')">
                    <i class="fas fa-building"></i>
                    <span>Browse Companies</span>
                </li>
                <li onclick="showSection('opportunities')">
                    <i class="fas fa-briefcase"></i> Browse Opportunities
                </li>
                <li onclick="showSection('applications')">
                    <i class="fas fa-paper-plane"></i> My Applications
                </li>
                <li onclick="showSection('profile')">
                    <i class="fas fa-user"></i> My Profile
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Overview Section -->
            <div id="overview" class="content-section active">
                <div class="section-header">
                    <h1><i class="fas fa-chart-line"></i> Dashboard Overview</h1>
                    <p class="section-subtitle">Track your internship and job search progress</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($internships) ?></h3>
                            <p>Available Internships</p>
                        </div>
                    </div>
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($jobs) ?></h3>
                            <p>Available Jobs</p>
                        </div>
                    </div>
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($applications) ?></h3>
                            <p>My Applications</p>
                        </div>
                    </div>
                </div>

                <div class="quick-actions">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="#" onclick="showSection('opportunities')" class="action-btn primary">
                            <i class="fas fa-search"></i>
                            <span>Browse Opportunities</span>
                        </a>
                        <a href="#" onclick="showSection('applications')" class="action-btn success">
                            <i class="fas fa-eye"></i>
                            <span>View Applications</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Companies Section -->
            <div id="companies" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-building"></i> Browse Companies</h1>
                    <p class="section-subtitle">Discover amazing companies offering internships and jobs</p>
                </div>

                <?php if (empty($companies)): ?>
                    <div class="empty-state">
                        <i class="fas fa-building"></i>
                        <h3>No Companies Available</h3>
                        <p>There are no companies registered yet.</p>
                    </div>
                <?php else: ?>
                    <div class="companies-grid">
                        <?php foreach ($companies as $company): ?>
                            <div class="company-card">
                                <div class="company-logo">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="company-info">
                                    <h3><?= $company['name'] ?? 'Company Name' ?></h3>
                                </div>
                                <div class="company-actions">
                                    <a href="<?= base_url('student/company-details/' . $company['id']) ?>" class="btn-details">
                                        View Details <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Opportunities Section -->
            <div id="opportunities" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-briefcase"></i> Available Opportunities</h1>
                    <p class="section-subtitle">Find your perfect internship or job opportunity</p>
                </div>

                <!-- Internships -->
                <div class="opportunities-section">
                    <div class="section-title">
                        <h2><i class="fas fa-building"></i> Internships</h2>
                        <span class="section-count"><?= count($internships) ?> available</span>
                    </div>

                    <?php if (empty($internships)): ?>
                        <div class="empty-state">
                            <i class="fas fa-building"></i>
                            <h3>No internships available</h3>
                            <p>Check back later for new internship opportunities.</p>
                        </div>
                    <?php else: ?>
                        <div class="opportunities-grid">
                            <?php foreach ($internships as $internship): ?>
                                <div class="opportunity-card">
                                    <div class="card-header">
                                        <h3 class="card-title"><?= $internship['title'] ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-description">
                                            <p><strong>Description:</strong> <?= substr($internship['description'], 0, 100) ?>...</p>
                                            <p><strong>Requirements:</strong> <?= substr($internship['requirements'], 0, 100) ?>...</p>
                                        </div>
                                        <div class="card-actions">
                                            <a href="<?= base_url('student/apply/internship/' . $internship['id']) ?>" class="btn btn-primary">
                                                <i class="fas fa-paper-plane"></i> Apply Now
                                            </a>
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
                        <h2><i class="fas fa-briefcase"></i> Jobs</h2>
                        <span class="section-count"><?= count($jobs) ?> available</span>
                    </div>

                    <?php if (empty($jobs)): ?>
                        <div class="empty-state">
                            <i class="fas fa-briefcase"></i>
                            <h3>No jobs available</h3>
                            <p>Check back later for new job opportunities.</p>
                        </div>
                    <?php else: ?>
                        <div class="opportunities-grid">
                            <?php foreach ($jobs as $job): ?>
                                <div class="opportunity-card">
                                    <div class="card-header">
                                        
                                        <h3 class="card-title"><?= $job['title'] ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-description">
                                            <p><strong>Description:</strong> <?= substr($job['description'], 0, 100) ?>...</p>
                                            <p><strong>Requirements:</strong> <?= substr($job['requirements'], 0, 100) ?>...</p>
                                        </div>
                                        <div class="card-actions">
                                            <a href="<?= base_url('student/apply/job/' . $job['id']) ?>" class="btn btn-primary">
                                                <i class="fas fa-paper-plane"></i> Apply Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Applications Section -->
            <div id="applications" class="content-section">
                <div class="section-header">
                    <h1><i class="fas fa-paper-plane"></i> My Applications</h1>
                    <p class="section-subtitle">Track the status of your internship and job applications</p>
                </div>

                <?php if (empty($applications)): ?>
                    <div class="empty-state">
                        <i class="fas fa-paper-plane"></i>
                        <h3>No applications yet</h3>
                        <p>You haven't applied for any positions yet. Start browsing opportunities!</p>
                        <a href="#" onclick="showSection('opportunities')" class="btn btn-primary">
                            <i class="fas fa-search"></i> Browse Opportunities
                        </a>
                    </div>
                <?php else: ?>
                    <div class="applications-grid">
                        <?php $appCounter = 1; ?>
                        <?php foreach ($applications as $app): ?>
                            <div class="application-card">
                                <div class="application-header">
                                    <div class="application-type">
                                        <i class="fas fa-<?= isset($app['internship_id']) ? 'building' : 'briefcase' ?>"></i>
                                        <?= $app['internship_title'] ?? $app['job_title'] ?? (isset($app['internship_id']) ? 'Internship' : 'Job') ?> Application
                                    </div>
                                    <div class="application-status status-<?= $app['status'] ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= ucfirst($app['status']) ?>
                                    </div>
                                </div>
                                <div class="application-body">
                                    <p><strong>Application ID:</strong> #<?= $appCounter++ ?></p>
                                    <p><strong>Company:</strong> <?= $app['company_name'] ?? 'Unknown Company' ?></p>
                                    <p><strong>Position:</strong> <?= $app['internship_title'] ?? $app['job_title'] ?? 'N/A' ?></p>
                                    <p><strong>Submitted:</strong> <?= date('M d, Y', strtotime($app['created_at'] ?? 'now')) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Profile Section -->
            <div id="profile" class="content-section">
                
                <?php if (empty($profile) || !is_array($profile)): ?>
                    <div style="background: #FFF3CD; border: 2px solid #FFC107; padding: 15px; border-radius: 8px; margin-bottom: 20px; color: #856404;">
                        <strong>⚠️ Setup Required:</strong> Profile data table needs to be created.
                        <a href="<?= base_url('setup_db_profiles.php') ?>" target="_blank" style="color: #0066cc; text-decoration: underline;">
                            Click here to set up now
                        </a>
                    </div>
                <?php endif; ?>
                
                <!-- Profile Header -->
                <div style="background: linear-gradient(135deg, #4A4A4A 0%, #688194 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                        <!-- Profile Picture -->
                        <div style="position: relative; flex-shrink: 0;">
                            <div id="profilePictureDisplay" onclick="selectProfilePicture()" style="width: 120px; height: 120px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold; color: #4A4A4A; border: 4px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.2); cursor: pointer;">
                                <?= substr(session()->get('user_name'), 0, 1) ?>
                            </div>
                            <input type="file" id="profilePictureInput" accept="image/*" style="display: none;" onchange="handleProfilePicture(event)">
                        </div>

                        <!-- Profile Info -->
                        <div style="flex: 1;">
                            <h1 style="margin: 0 0 8px 0; font-size: 2rem; font-weight: 700; color: white;"><?= session()->get('user_name') ?></h1>
                            <p style="margin: 0 0 15px 0; font-size: 1.1rem; opacity: 0.95;">
                                <i class="fas fa-graduation-cap"></i>
                                <?= !empty($profile['education_degree']) ? htmlspecialchars($profile['education_degree']) : 'Student' ?>
                            </p>
                            <div style="display: flex; gap: 20px; flex-wrap: wrap; font-size: 1rem;">
                                <div style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: rgba(255,255,255,0.15); border-radius: 6px;">
                                    <i class="fas fa-envelope"></i>
                                    <span><?= session()->get('user_email') ?></span>
                                </div>
                                <?php if (!empty($profile['phone'])): ?>
                                <div style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: rgba(255,255,255,0.15); border-radius: 6px;">
                                    <i class="fas fa-phone"></i>
                                    <span><?= htmlspecialchars($profile['phone']) ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Edit Button -->
                        <button onclick="editProfile()" style="padding: 12px 24px; background: white; color: #4A4A4A; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; white-space: nowrap; font-size: 1rem; transition: all 0.3s ease; height: fit-content;">
                            <i class="fas fa-edit"></i> Edit Profile
                        </button>
                    </div>
                </div>

                <!-- Profile Details Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    
                    <!-- Education Card -->
                    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid #4A4A4A; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';">
                        <h3 style="margin: 0 0 15px 0; color: #4A4A4A; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-graduation-cap" style="color: #688194; font-size: 1.5rem;"></i>
                            Education
                        </h3>
                        <?php if (!empty($profile['education_institution'])): ?>
                            <div>
                                <p style="margin: 0 0 5px 0; color: #4A4A4A; font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($profile['education_institution']) ?></p>
                                <p style="margin: 0 0 5px 0; color: #666;"><?= htmlspecialchars($profile['education_degree']) ?></p>
                                <?php if (!empty($profile['education_start_year']) && !empty($profile['education_end_year'])): ?>
                                    <p style="margin: 0; color: #999; font-size: 0.9rem;">
                                        <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($profile['education_start_year']) ?> - <?= htmlspecialchars($profile['education_end_year']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <p style="margin: 0; color: #999; font-style: italic;">No education details added yet</p>
                        <?php endif; ?>
                    </div>

                    <!-- Experience Card -->
                    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid #688194; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';">
                        <h3 style="margin: 0 0 15px 0; color: #4A4A4A; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-briefcase" style="color: #688194; font-size: 1.5rem;"></i>
                            Experience
                        </h3>
                        <?php if (!empty($profile['experience_position'])): ?>
                            <div>
                                <p style="margin: 0 0 5px 0; color: #4A4A4A; font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($profile['experience_position']) ?></p>
                                <p style="margin: 0 0 5px 0; color: #666;"><?= htmlspecialchars($profile['experience_company']) ?></p>
                                <?php if (!empty($profile['experience_start_year']) && !empty($profile['experience_end_year'])): ?>
                                    <p style="margin: 0 0 8px 0; color: #999; font-size: 0.9rem;">
                                        <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($profile['experience_start_year']) ?> - <?= htmlspecialchars($profile['experience_end_year']) ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($profile['experience_description'])): ?>
                                    <p style="margin: 0; color: #666; font-size: 0.95rem; line-height: 1.5;">
                                        <?= htmlspecialchars(substr($profile['experience_description'], 0, 120)) ?>...
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <p style="margin: 0; color: #999; font-style: italic;">No experience details added yet</p>
                        <?php endif; ?>
                    </div>

                    <!-- Skills Card -->
                    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid #CBCBCB; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';">
                        <h3 style="margin: 0 0 15px 0; color: #4A4A4A; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-star" style="color: #688194; font-size: 1.5rem;"></i>
                            Skills
                        </h3>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <?php 
                            $skills = !empty($profile['skills']) ? array_filter(array_map('trim', explode(',', $profile['skills']))) : [];
                            if (!empty($skills)):
                                foreach ($skills as $skill):
                                    ?>
                                    <span style="background: linear-gradient(135deg, #688194, #4A4A4A); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.9rem; font-weight: 500; display: inline-block;">
                                        <?= htmlspecialchars($skill) ?>
                                    </span>
                                    <?php
                                endforeach;
                            else:
                                ?>
                                <p style="margin: 0; color: #999; font-style: italic;">No skills added yet</p>
                            <?php endif; ?>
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
            
            // Remove active class from all menu items
            const menuItems = document.querySelectorAll('.sidebar-menu li');
            menuItems.forEach(item => item.classList.remove('active'));
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Add active class to clicked menu item
            const clickedItem = event.target.closest('li');
            if (clickedItem) {
                clickedItem.classList.add('active');
            }
            
            // Close dropdown when navigating
            closeDropdown();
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
        
        function selectProfilePicture() {
            document.getElementById('profilePictureInput').click();
        }
        
        function handleProfilePicture(event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const profilePictureDisplay = document.getElementById('profilePictureDisplay');
                    profilePictureDisplay.style.backgroundImage = `url(${e.target.result})`;
                    profilePictureDisplay.textContent = '';
                    profilePictureDisplay.style.backgroundSize = 'cover';
                    profilePictureDisplay.style.backgroundPosition = 'center';
                    profilePictureDisplay.style.backgroundRepeat = 'no-repeat';
                    
                    // Save to localStorage for persistence
                    localStorage.setItem('profilePicture', e.target.result);
                    
                    // Show success message
                    showNotification('Profile picture updated successfully!');
                };
                reader.readAsDataURL(file);
            } else {
                alert('Please select a valid image file.');
            }
        }
        
        function editProfile() {
            console.log('editProfile function called');
            
            // Fetch current profile from database
            const currentProfile = <?php echo json_encode($profile ?? []); ?>;
            console.log('Profile data:', currentProfile);
            
            // Create edit profile modal
            const modal = document.createElement('div');
            modal.id = 'editProfileModal';
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.background = 'rgba(0,0,0,0.6)';
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            modal.style.zIndex = '10000';
            modal.style.overflowY = 'auto';
            modal.style.padding = '20px';
            
            const formContainer = document.createElement('div');
            formContainer.style.background = 'white';
            formContainer.style.padding = '30px';
            formContainer.style.borderRadius = '12px';
            formContainer.style.maxWidth = '650px';
            formContainer.style.width = '100%';
            formContainer.style.margin = 'auto';
            formContainer.style.marginTop = '20px';
            formContainer.style.marginBottom = '20px';
            formContainer.style.boxShadow = '0 10px 40px rgba(0,0,0,0.2)';
            
            // Create form
            const form = document.createElement('form');
            form.id = 'editProfileForm';
            
            // Helper to create input
            function createInput(label, name, type = 'text', placeholder = '', rows = null) {
                const div = document.createElement('div');
                div.style.marginBottom = '15px';
                
                const labelEl = document.createElement('label');
                labelEl.style.display = 'block';
                labelEl.style.marginBottom = '8px';
                labelEl.style.fontWeight = '600';
                labelEl.style.color = '#4A4A4A';
                labelEl.textContent = label;
                
                let inputEl;
                if (rows) {
                    inputEl = document.createElement('textarea');
                    inputEl.rows = rows;
                } else {
                    inputEl = document.createElement('input');
                    inputEl.type = type;
                }
                
                inputEl.name = name;
                inputEl.style.width = '100%';
                inputEl.style.padding = '12px';
                inputEl.style.border = '2px solid #CBCBCB';
                inputEl.style.borderRadius = '8px';
                inputEl.style.fontFamily = 'inherit';
                inputEl.style.boxSizing = 'border-box';
                if (placeholder) inputEl.placeholder = placeholder;
                
                const value = currentProfile && currentProfile[name] ? currentProfile[name] : '';
                if (rows) {
                    inputEl.textContent = value;
                } else {
                    inputEl.value = value;
                }
                
                div.appendChild(labelEl);
                div.appendChild(inputEl);
                return div;
            }
            
            // Title
            const title = document.createElement('h2');
            title.style.margin = '0 0 30px 0';
            title.style.color = '#4A4A4A';
            title.style.fontSize = '1.8rem';
            title.style.fontWeight = '700';
            title.textContent = 'Edit Your Profile';
            form.appendChild(title);
            
            // Personal Information Section
            let section = document.createElement('h3');
            section.style.color = '#688194';
            section.style.margin = '20px 0 15px 0';
            section.style.fontWeight = '700';
            section.style.fontSize = '1.2rem';
            section.style.borderBottom = '2px solid #688194';
            section.style.paddingBottom = '10px';
            section.textContent = '📝 Personal Information';
            form.appendChild(section);
            
            form.appendChild(createInput('About You', 'about', 'text', 'Tell us about yourself...', 3));
            form.appendChild(createInput('📍 Address', 'address', 'text', 'Full address'));
            form.appendChild(createInput('📱 Phone Number', 'phone', 'tel', '+92 300 1234567'));
            
            // Education Section
            let hr = document.createElement('hr');
            hr.style.border = 'none';
            hr.style.borderTop = '2px solid #CBCBCB';
            hr.style.margin = '25px 0';
            form.appendChild(hr);
            
            section = document.createElement('h3');
            section.style.color = '#688194';
            section.style.margin = '20px 0 15px 0';
            section.style.fontWeight = '700';
            section.style.fontSize = '1.2rem';
            section.style.borderBottom = '2px solid #688194';
            section.style.paddingBottom = '10px';
            section.textContent = '🎓 Education';
            form.appendChild(section);
            
            form.appendChild(createInput('Institution Name', 'education_institution', 'text', 'e.g., UET MARDAN'));
            form.appendChild(createInput('Degree', 'education_degree', 'text', 'e.g., BSC'));
            form.appendChild(createInput('Field of Study', 'education_field', 'text', 'e.g., Computer Science'));
            
            let yearGrid = document.createElement('div');
            yearGrid.style.display = 'grid';
            yearGrid.style.gridTemplateColumns = '1fr 1fr';
            yearGrid.style.gap = '15px';
            yearGrid.style.marginBottom = '20px';
            
            let yearDiv1 = document.createElement('div');
            yearDiv1.appendChild(createInput('Start Year', 'education_start_year', 'number', '2020'));
            yearGrid.appendChild(yearDiv1.firstChild);
            
            let yearDiv2 = document.createElement('div');
            yearDiv2.appendChild(createInput('End Year', 'education_end_year', 'number', '2024'));
            yearGrid.appendChild(yearDiv2.firstChild);
            
            form.appendChild(yearGrid);
            
            // Work Experience Section
            hr = document.createElement('hr');
            hr.style.border = 'none';
            hr.style.borderTop = '2px solid #CBCBCB';
            hr.style.margin = '25px 0';
            form.appendChild(hr);
            
            section = document.createElement('h3');
            section.style.color = '#688194';
            section.style.margin = '20px 0 15px 0';
            section.style.fontWeight = '700';
            section.style.fontSize = '1.2rem';
            section.style.borderBottom = '2px solid #688194';
            section.style.paddingBottom = '10px';
            section.textContent = '💼 Work Experience';
            form.appendChild(section);
            
            form.appendChild(createInput('Job Title / Position', 'experience_position', 'text', 'e.g., Web Developer'));
            form.appendChild(createInput('Company Name', 'experience_company', 'text', 'e.g., Xenovo Soft'));
            form.appendChild(createInput('Description', 'experience_description', 'text', 'Describe your responsibilities...', 3));
            
            yearGrid = document.createElement('div');
            yearGrid.style.display = 'grid';
            yearGrid.style.gridTemplateColumns = '1fr 1fr';
            yearGrid.style.gap = '15px';
            yearGrid.style.marginBottom = '20px';
            
            yearDiv1 = document.createElement('div');
            yearDiv1.appendChild(createInput('Start Year', 'experience_start_year', 'number', '2023'));
            yearGrid.appendChild(yearDiv1.firstChild);
            
            yearDiv2 = document.createElement('div');
            yearDiv2.appendChild(createInput('End Year', 'experience_end_year', 'number', '2024'));
            yearGrid.appendChild(yearDiv2.firstChild);
            
            form.appendChild(yearGrid);
            
            // Skills Section
            hr = document.createElement('hr');
            hr.style.border = 'none';
            hr.style.borderTop = '2px solid #CBCBCB';
            hr.style.margin = '25px 0';
            form.appendChild(hr);
            
            section = document.createElement('h3');
            section.style.color = '#688194';
            section.style.margin = '20px 0 15px 0';
            section.style.fontWeight = '700';
            section.style.fontSize = '1.2rem';
            section.style.borderBottom = '2px solid #688194';
            section.style.paddingBottom = '10px';
            section.textContent = '⭐ Skills';
            form.appendChild(section);
            
            form.appendChild(createInput('Skills', 'skills', 'text', 'Separate skills with commas: JavaScript, Python, React', 3));
            
            // Buttons
            let buttonDiv = document.createElement('div');
            buttonDiv.style.display = 'flex';
            buttonDiv.style.gap = '10px';
            buttonDiv.style.justifyContent = 'flex-end';
            buttonDiv.style.marginTop = '30px';
            
            let cancelBtn = document.createElement('button');
            cancelBtn.type = 'button';
            cancelBtn.textContent = 'Cancel';
            cancelBtn.style.padding = '12px 24px';
            cancelBtn.style.border = '2px solid #CBCBCB';
            cancelBtn.style.background = 'white';
            cancelBtn.style.borderRadius = '8px';
            cancelBtn.style.cursor = 'pointer';
            cancelBtn.style.fontWeight = '600';
            cancelBtn.style.color = '#4A4A4A';
            cancelBtn.style.transition = 'all 0.3s ease';
            cancelBtn.onclick = () => modal.remove();
            
            let submitBtn = document.createElement('button');
            submitBtn.type = 'submit';
            submitBtn.textContent = 'Save Profile';
            submitBtn.style.padding = '12px 24px';
            submitBtn.style.background = 'linear-gradient(135deg, #4A4A4A, #688194)';
            submitBtn.style.color = 'white';
            submitBtn.style.border = 'none';
            submitBtn.style.borderRadius = '8px';
            submitBtn.style.cursor = 'pointer';
            submitBtn.style.fontWeight = '600';
            submitBtn.style.transition = 'all 0.3s ease';
            
            buttonDiv.appendChild(cancelBtn);
            buttonDiv.appendChild(submitBtn);
            form.appendChild(buttonDiv);
            
            formContainer.appendChild(form);
            modal.appendChild(formContainer);
            
            // Append modal to body
            document.body.appendChild(modal);
            console.log('Modal appended to DOM');
            
            // Handle form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');
                
                const formData = new FormData(this);
                console.log('FormData:', Object.fromEntries(formData));
                
                fetch('<?php echo base_url('student/saveProfile'); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data && data.success) {
                        modal.remove();
                        showNotification('Profile updated successfully!');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        alert('Error: ' + (data?.error || 'Unknown error occurred'));
                        console.error('Profile save error:', data);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Failed to save profile: ' + error.message);
                });
            });
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                z-index: 1000;
                font-weight: 500;
                animation: slideIn 0.3s ease-out;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Load saved profile picture on page load
        window.addEventListener('load', function() {
            const savedPicture = localStorage.getItem('profilePicture');
            if (savedPicture) {
                const profilePictureDisplay = document.getElementById('profilePictureDisplay');
                profilePictureDisplay.style.backgroundImage = `url(${savedPicture})`;
                profilePictureDisplay.textContent = '';
                profilePictureDisplay.style.backgroundSize = 'cover';
                profilePictureDisplay.style.backgroundPosition = 'center';
                profilePictureDisplay.style.backgroundRepeat = 'no-repeat';
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const userDropdown = document.querySelector('.user-dropdown');
            
            if (!userDropdown.contains(event.target)) {
                closeDropdown();
            }
        });
    </script>
    </script>
</body>
</html>
