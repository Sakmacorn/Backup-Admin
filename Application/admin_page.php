<?php
$page = $_GET['page'] ?? 'dashboard';
$validPages = ['dashboard', 'users', 'incidents', 'reports', 'logs'];
if (!in_array($page, $validPages, true)) {
    $page = 'dashboard';
}
$pageTitles = [
    'dashboard' => 'Dashboard Overview',
    'users' => 'User Management',
    'incidents' => 'Incident Records',
    'reports' => 'Reports',
    'logs' => 'Activity Logs'
];
$pageTitle = $pageTitles[$page];

// Handle AJAX POST requests before rendering HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_incident'])) {
    include __DIR__ . '/connection/db_connect.php';
    include __DIR__ . '/pages/incidents.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - BFP</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />

    <!-- BFP Admin Styles -->
    <link href="css/css/bootstrap.css" rel="stylesheet" />
    <style>
    body {
        min-height: 100vh;
        overflow-x: hidden;
    }

    #topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 24px;
        background: #fff;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .filter-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .dash-card-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 1rem;
    }

    .sidebar-toggle {
        display: none;
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 22px;
        cursor: pointer;
    }

    #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        z-index: 1000;
        overflow-y: auto;
    }

    #sidebar .sidebar-link,
    #sidebar .sidebar-link span,
    #sidebar .sidebar-link i {
        color: #fff !important;
    }

    #main-content {
        margin-left: 250px;
        transition: margin-left 0.3s ease;
        min-height: 100vh;
    }

    .page {
        display: none;
    }

    .page.active {
        display: block;
    }

    @media (max-width: 992px) {

        #sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        #sidebar .sidebar-link,
        #sidebar .sidebar-link>.sidebar-label,
        #sidebar .sidebar-link i,
        #sidebar .sidebar-link *,
        #sidebar .sidebar-brand,
        #sidebar .sidebar-brand *,
        #sidebar .sidebar-section,
        #sidebar .sidebar-bottom .sidebar-link,
        #sidebar .sidebar-bottom .sidebar-link span {
            color: #fff !important;
        }


        #sidebar.show {
            transform: translateX(0);

        }

        #main-content {
            margin-left: 0;
        }

        .sidebar-toggle {
            display: block;
        }

        .topbar-avatar {
            display: none;
        }

        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-bar .form-control,
        .filter-bar .form-select,
        .filter-bar .btn-bfp {
            width: 100% !important;

        }

        .dash-card-title {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .pagination {
            flex-wrap: wrap;
        }

        .content-area {
            padding-top: 16px;
        }
    }

    @media (max-width: 768px) {
        #sidebar {
            width: 250px !important;
        }

        #sidebar .sidebar-label,
        #sidebar .brand-name {
            display: inline !important;
        }

        #sidebar .sidebar-section,
        #sidebar .brand-sub {
            display: block !important;
        }

        #main-content {
            margin-left: 0 !important;
        }

        #topbar {
            padding: 12px 16px;
        }

        .filter-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .dash-card-title {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }
    }
    </style>
</head>

<body>

    <!-- ══════════════════════════════════════════
         SIDEBAR
    ══════════════════════════════════════════ -->
    <div id="sidebar">

        <div class="sidebar-brand">
            <div class="d-flex align-items-center">
                <div class="brand-icon">BFP</div>
                <span class="brand-name">BFP System</span>
            </div>
            <div class="brand-sub">Admin Panel</div>
        </div>

        <div class="sidebar-section">Main</div>

        <a href="?page=dashboard" class="sidebar-link<?php echo $page === 'dashboard' ? ' active' : ''; ?>" data-page="dashboard">
            <i class="bi bi-speedometer2"></i>
            <span class="sidebar-label">Dashboard</span>
        </a>

        <a href="?page=users" class="sidebar-link<?php echo $page === 'users' ? ' active' : ''; ?>" data-page="users">
            <i class="bi bi-people"></i>
            <span class="sidebar-label">Users</span>
        </a>

        <a href="?page=incidents" class="sidebar-link<?php echo $page === 'incidents' ? ' active' : ''; ?>" data-page="incidents">
            <i class="bi bi-fire"></i>
            <span class="sidebar-label">Incidents</span>
        </a>

        <div class="sidebar-section">System</div>

        <a href="?page=reports" class="sidebar-link<?php echo $page === 'reports' ? ' active' : ''; ?>" data-page="reports">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span class="sidebar-label">Reports</span>
        </a>

        <a href="?page=logs" class="sidebar-link<?php echo $page === 'logs' ? ' active' : ''; ?>" data-page="logs">
            <i class="bi bi-journal-text"></i>
            <span class="sidebar-label">Activity Logs</span>
        </a>

        <div class="sidebar-bottom">
            <a class="sidebar-link logout-link" href="login.php">
                <i class="bi bi-box-arrow-left"></i>
                <span class="sidebar-label">Logout</span>
            </a>
        </div>

    </div>

    <!-- ══════════════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════════════ -->
    <div id="main-content">

        <!-- TOPBAR -->
        <div id="topbar">
            <div>
                <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                <h5 id="page-title"><?php echo htmlspecialchars($pageTitle); ?></h5>
                <small id="page-sub">Welcome back, Admin</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <small class="text-muted d-none d-md-block" id="current-datetime"></small>
                <div class="topbar-avatar" title="Admin">A</div>
            </div>
        </div>

        <div class="content-area">

            <!-- DASHBOARD -->
            <div id="page-dashboard" class="page<?php echo $page === 'dashboard' ? ' active' : ''; ?>">
                <?php include 'pages/dashboard.php'; ?>
            </div>

            <!-- USERS -->
            <div id="page-users" class="page<?php echo $page === 'users' ? ' active' : ''; ?>">
                <?php include 'pages/users.php'; ?>
            </div>

            <!-- INCIDENTS -->
            <div id="page-incidents" class="page<?php echo $page === 'incidents' ? ' active' : ''; ?>">
                <?php include 'pages/incidents.php'; ?>
            </div>

            <!-- REPORTS -->
            <div id="page-reports" class="page<?php echo $page === 'reports' ? ' active' : ''; ?>">
                <?php include 'pages/reports.php'; ?>
            </div>

            <!-- ACTIVITY LOGS -->
            <div id="page-logs" class="page<?php echo $page === 'logs' ? ' active' : ''; ?>">
                <?php include 'pages/Logs.php'; ?>
            </div>

        </div><!-- /.content-area -->

    </div><!-- /#main-content -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ══════════════════════════════════════════
         NAVIGATION SCRIPT
    ══════════════════════════════════════════ -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Navigation script loaded'); // 👈 DEBUG
        const pageTitles = {
            dashboard: 'Dashboard Overview',
            users: 'User Management',
            incidents: 'Incident Records',
            reports: 'Reports',
            logs: 'Activity Logs'
        };

        function navigateTo(page) {
            console.log('Navigating to:', page); // 👈 DEBUG
            /* Hide all pages */
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            /* Show target */
            const targetPage = document.getElementById('page-' + page);
            if (targetPage) {
                targetPage.classList.add('active');
                console.log('Page shown:', 'page-' + page); // 👈 DEBUG
            } else {
                console.log('Page not found:', 'page-' + page); // 👈 DEBUG
            }
            /* Sidebar highlight */
            document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
            const activeLink = document.querySelector(`.sidebar-link[data-page="${page}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }
            /* Update topbar title */
            document.getElementById('page-title').textContent = pageTitles[page] ?? page;
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        const urlParams = new URLSearchParams(window.location.search);
        const initialPage = urlParams.get('page');
        if (initialPage) {
            navigateTo(initialPage);
        }

        /* Sidebar links */
        document.querySelectorAll('.sidebar-link[data-page]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Sidebar clicked:', this.getAttribute('data-page')); // 👈 DEBUG
                navigateTo(this.getAttribute('data-page'));
                if (window.innerWidth <= 1200) {
                    document.getElementById('sidebar').classList.remove('show');
                }
            });
        });

        /* "View all →" links inside dashboard cards */
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[data-page]');
            if (link && !link.classList.contains('sidebar-link')) {
                e.preventDefault();
                console.log("Clicked:", this.getAttribute('data-page')); // 👈 ADD THIS
                navigateTo(link.getAttribute('data-page'));
            }
        });

        /* User modal open/edit/view handling */
        document.addEventListener('click', function(e) {
            const addButton = e.target.closest('[data-action="open-user-modal"]');
            if (addButton) {
                e.preventDefault();
                const modalEl = document.getElementById('userModal');
                if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                    modalEl.querySelector('.modal-title').textContent = 'Add New User';
                    modalEl.querySelector('#userId').value = '';
                    modalEl.querySelector('#firstName').value = '';
                    modalEl.querySelector('#lastName').value = '';
                    modalEl.querySelector('#username').value = '';
                    modalEl.querySelector('#password').value = '';
                    modalEl.querySelector('#role').value = 'Admin';
                    new bootstrap.Modal(modalEl).show();
                }
                return;
            }

            const viewTrigger = e.target.closest('[data-action="view-user"]');
            if (viewTrigger) {
                e.preventDefault();
                const modalEl = document.getElementById('viewUserModal');
                if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                    const fullName = `${viewTrigger.dataset.firstName || ''} ${viewTrigger.dataset.lastName || ''}`.trim();
                    modalEl.querySelector('#viewUserFullName').textContent = fullName || 'N/A';
                    modalEl.querySelector('#viewUserUsername').textContent = viewTrigger.dataset.username || 'N/A';
                    modalEl.querySelector('#viewUserRole').textContent = viewTrigger.dataset.role || 'N/A';
                    modalEl.querySelector('#viewUserEmail').textContent = viewTrigger.dataset.email || 'N/A';
                    modalEl.querySelector('#viewUserContact').textContent = viewTrigger.dataset.contact || 'N/A';
                    modalEl.querySelector('#viewUserAddress').textContent = viewTrigger.dataset.address || 'N/A';
                    new bootstrap.Modal(modalEl).show();
                }
                return;
            }

            const editTrigger = e.target.closest('[data-action="edit-user"]');
            if (editTrigger) {
                e.preventDefault();
                const modalEl = document.getElementById('userModal');
                if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                    modalEl.querySelector('.modal-title').textContent = 'Edit User';
                    modalEl.querySelector('#userId').value = editTrigger.dataset.userId || '';
                    modalEl.querySelector('#firstName').value = editTrigger.dataset.firstName || '';
                    modalEl.querySelector('#lastName').value = editTrigger.dataset.lastName || '';
                    modalEl.querySelector('#username').value = editTrigger.dataset.username || '';
                    modalEl.querySelector('#password').value = '';
                    modalEl.querySelector('#role').value = editTrigger.dataset.role || 'Admin';
                    new bootstrap.Modal(modalEl).show();
                }
                return;
            }
        });

        /* Live clock in topbar */
        function updateClock() {
            const el = document.getElementById('current-datetime');
            if (el) {
                el.textContent = new Date().toLocaleString('en-PH', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }
        updateClock();
        setInterval(updateClock, 60000);

        // Make toggleSidebar available globally
        window.toggleSidebar = toggleSidebar;
    });
    </script>

</body>

</html>