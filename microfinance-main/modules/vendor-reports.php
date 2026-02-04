<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Reports & Analytics</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="icon" type="image/png" href="../img/logo.png">
</head>
<body>
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <i data-lucide="sun" class="sun-icon"></i>
    <i data-lucide="moon" class="moon-icon"></i>
  </button>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="logo-container">
        <div class="logo-wrapper">
          <img src="../img/logo.png" alt="Logo" class="logo">
        </div>
        <div class="logo-text">
          <h2 class="app-name">Microfinance</h2>
          <span class="app-tagline">32005</span>
        </div>
      </div>
      <button class="sidebar-toggle" id="sidebarToggle">
        <i data-lucide="panel-left-close"></i>
      </button>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">
        <span class="nav-section-title">MAIN MENU</span>
        <a href="dashboard.php" class="nav-item">
          <i data-lucide="layout-dashboard"></i>
          <span>Dashboard</span>
        </a>
        <div class="nav-item-group">
          <button class="nav-item has-submenu active" data-module="vendor">
            <div class="nav-item-content">
              <i data-lucide="store"></i>
              <span>Vendor Portal</span>
            </div>
            <i data-lucide="chevron-down" class="submenu-icon"></i>
          </button>
          <div class="submenu active" id="submenu-vendor">
            <a href="vendor-registration.php" class="submenu-item">
              <i data-lucide="user-plus"></i>
              <span>Vendor Registration Administration</span>
            </a>
            <a href="vendor-profile.php" class="submenu-item">
              <i data-lucide="user-circle"></i>
              <span>Vendor Profile Management</span>
            </a>
            <a href="vendor-accreditation.php" class="submenu-item">
              <i data-lucide="shield-check"></i>
              <span>Vendor Accreditation & Compliance Review</span>
            </a>
            <a href="vendor-contracts.php" class="submenu-item">
              <i data-lucide="file-text"></i>
              <span>Contract & Document Oversight</span>
            </a>
            <a href="vendor-performance.php" class="submenu-item">
              <i data-lucide="bar-chart-3"></i>
              <span>Vendor Performance Monitoring</span>
            </a>
            <a href="vendor-reports.php" class="submenu-item active">
              <i data-lucide="pie-chart"></i>
              <span>Vendor Reports & Analytics</span>
            </a>
          </div>
        </div>
      </div>
      <div class="nav-section">
        <span class="nav-section-title">SETTINGS</span>
        <a href="#" class="nav-item"><i data-lucide="settings"></i><span>Configuration</span></a>
        <a href="#" class="nav-item"><i data-lucide="shield"></i><span>Security</span></a>
        <a href="../login.php" class="nav-item"><i data-lucide="log-out"></i><span>Logout</span></a>
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="user-profile">
        <div class="user-avatar"><img src="../img/profile.png" alt="User"></div>
        <div class="user-info">
          <span class="user-name">John Doe</span>
          <span class="user-role">Administrator</span>
        </div>
        <button class="user-menu-btn"><i data-lucide="more-vertical"></i></button>
      </div>
    </div>
  </aside>

  <main class="main-content">
    <header class="page-header">
      <div class="header-left">
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i data-lucide="menu"></i></button>
        <div class="header-title">
          <h1>Vendor Reports & Analytics</h1>
          <p>Vendor performance reports, Compliance reports</p>
        </div>
      </div>
      <div class="header-right">
        <div class="search-box"><i data-lucide="search"></i><input type="search" placeholder="Search..."></div>
        <button class="icon-btn"><i data-lucide="bell"></i></button>
      </div>
    </header>
    <div class="content-wrapper">
      <div class="content-card">
        <div class="card-header">
          <div>
            <h3 class="card-title">Reports & Analytics</h3>
            <p class="card-subtitle">Vendor performance reports, Compliance reports</p>
          </div>
          <div class="card-actions">
            <button class="btn btn-primary">
              <i data-lucide="file-bar-chart"></i>
              Generate Report
            </button>
            <button class="btn btn-outline">
              <i data-lucide="pie-chart"></i>
              Performance Report
            </button>
            <button class="btn btn-secondary">
              <i data-lucide="shield"></i>
              Compliance Report
            </button>
            <button class="btn btn-secondary btn-export">
              <i data-lucide="download"></i>
              Export
            </button>
          </div>
        </div>
        <div class="card-body">
          <p style="color: var(--label-text-light);">Generate vendor performance reports and compliance reports.</p>
        </div>
      </div>
    </div>
  </main>
  <script src="../js/dashboard.js"></script>
  <script src="../js/vendor.js"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
