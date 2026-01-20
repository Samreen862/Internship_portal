<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Companies - Internship Portal</title>
    <link rel="stylesheet" href="<?= base_url('public/css/modern-style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background: linear-gradient(135deg, #FFFFE4 0%, #f5f5f0 100%);
            min-height: 100vh;
        }

        .companies-container {
            display: flex;
            min-height: 100vh;
            padding-top: 80px;
        }

        .companies-main {
            flex: 1;
            padding: 3rem 2rem;
        }

        .companies-header {
            margin-bottom: 3rem;
            text-align: center;
        }

        .companies-header h1 {
            color: #4A4A4A;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            letter-spacing: -1px;
        }

        .companies-header p {
            color: #688194;
            font-size: 1.2rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Search & Filter */
        .companies-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 2.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            max-width: 450px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 1rem 1.25rem 1rem 2.8rem;
            border: 2px solid #CBCBCB;
            border-radius: 14px;
            font-size: 1rem;
            background: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }

        .search-box input::placeholder {
            color: #CBCBCB;
        }

        .search-box input:focus {
            outline: none;
            border-color: #688194;
            box-shadow: 0 0 0 4px rgba(104, 129, 148, 0.15);
            background: #FFFFE4;
        }

        .search-box i {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #688194;
            font-size: 1.1rem;
        }

        /* Company Grid */
        .companies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2.5rem;
            margin-bottom: 3rem;
        }

        .company-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(74, 74, 74, 0.08);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
        }

        .company-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4A4A4A, #688194, #CBCBCB);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .company-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 16px 40px rgba(104, 129, 148, 0.2);
            border-color: #688194;
        }

        .company-card:hover::before {
            opacity: 1;
        }

        .card-logo-section {
            background: linear-gradient(135deg, #4A4A4A 0%, #688194 100%);
            padding: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 160px;
            position: relative;
            overflow: hidden;
        }

        .card-logo-section::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 228, 0.1);
            border-radius: 50%;
            top: -50px;
            right: -50px;
        }

        .company-logo {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 228, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.8rem;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-body {
            padding: 2rem 1.8rem;
        }

        .company-name {
            color: #4A4A4A;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            line-height: 1.4;
            letter-spacing: -0.5px;
        }

        .company-description {
            color: #688194;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.2rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.8rem;
            font-weight: 500;
        }

        /* Badges */
        .company-badges {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, rgba(74, 74, 74, 0.08), rgba(104, 129, 148, 0.08));
            color: #4A4A4A;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid #CBCBCB;
            transition: all 0.3s ease;
        }

        .badge:hover {
            background: linear-gradient(135deg, #4A4A4A, #688194);
            color: white;
            border-color: #4A4A4A;
            transform: translateY(-2px);
        }

        .badge i {
            font-size: 0.8rem;
        }

        .card-footer {
            padding: 0 1.8rem 1.8rem;
        }

        .view-company-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, #4A4A4A 0%, #688194 100%);
            color: white;
            border: none;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.98rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 16px rgba(74, 74, 74, 0.15);
            letter-spacing: 0.3px;
        }

        .view-company-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(104, 129, 148, 0.3);
        }

        .view-company-btn i {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .view-company-btn:hover i {
            transform: translateX(5px);
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.8rem 1.8rem;
            margin-bottom: 2rem;
            background: white;
            color: #4A4A4A;
            border: 2px solid #4A4A4A;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(74, 74, 74, 0.1);
        }

        .back-button:hover {
            background: linear-gradient(135deg, #4A4A4A, #688194);
            color: white;
            border-color: #688194;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(74, 74, 74, 0.2);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-state i {
            font-size: 5rem;
            color: #CBCBCB;
            margin-bottom: 1.5rem;
            opacity: 0.7;
        }

        .empty-state h3 {
            color: #4A4A4A;
            font-size: 1.8rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
        }

        .empty-state p {
            color: #688194;
            font-size: 1.05rem;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .companies-main {
                padding: 1.5rem 1rem;
            }

            .companies-header h1 {
                font-size: 2.2rem;
            }

            .companies-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .companies-controls {
                flex-direction: column;
            }

            .search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 1024px) {
            .companies-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
    </style>
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.8rem;
        }

        /* Badges */
        .company-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            background: rgba(15, 118, 110, 0.1);
            color: #0f766e;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge i {
            font-size: 0.75rem;
        }

        .card-footer {
            padding: 0 1.5rem 1.5rem;
        }

        .view-company-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #0f766e 0%, #1a5f57 100%);
            color: white;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-company-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.3);
        }

        .view-company-btn i {
            transition: transform 0.3s ease;
        }

        .view-company-btn:hover i {
            transform: translateX(4px);
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            margin-bottom: 2rem;
            background: white;
            color: #0f766e;
            border: 2px solid #0f766e;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: #0f766e;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            color: #374151;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #9ca3af;
            font-size: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .companies-main {
                padding: 1.5rem 1rem;
            }

            .companies-header h1 {
                font-size: 2rem;
            }

            .companies-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .companies-controls {
                flex-direction: column;
            }

            .search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 1024px) {
            .companies-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }
    </style>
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

    <div class="companies-container">
        <div class="companies-main">
            <a href="<?= base_url('student/dashboard') ?>" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>

            <div class="companies-header">
                <h1><i class="fas fa-building"></i> Browse Companies</h1>
                <p>Discover amazing companies offering internships and jobs</p>
            </div>

            <?php if (empty($companies)): ?>
                <div class="empty-state">
                    <i class="fas fa-building"></i>
                    <h3>No Companies Available</h3>
                    <p>There are no companies registered yet.</p>
                </div>
            <?php else: ?>
                <div class="companies-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search companies..." onkeyup="filterCompanies()">
                    </div>
                </div>

                <div class="companies-grid" id="companiesGrid">
                    <?php foreach ($companies as $company): ?>
                        <div class="company-card" data-company="<?= strtolower($company['name']) ?>">
                            <div class="card-logo-section">
                                <div class="company-logo">
                                    <i class="fas fa-building"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <h2 class="company-name"><?= htmlspecialchars($company['name']) ?></h2>
                                <p class="company-description"><?= htmlspecialchars(substr($company['description'] ?? 'Leading company', 0, 120)) ?></p>
                                <div class="company-badges">
                                    <span class="badge"><i class="fas fa-briefcase"></i> Hiring</span>
                                    <span class="badge"><i class="fas fa-graduation-cap"></i> Internships</span>
                                    <span class="badge"><i class="fas fa-globe"></i> Remote</span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="<?= base_url('student/company-details/' . $company['id']) ?>" class="view-company-btn">
                                    <span>View Details</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
        
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const userDropdown = document.querySelector('.user-dropdown');
            
            if (!userDropdown.contains(event.target)) {
                closeDropdown();
            }
        });

        function filterCompanies() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.company-card');

            cards.forEach(card => {
                const companyName = card.getAttribute('data-company');
                if (companyName.includes(input)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
