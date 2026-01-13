<?php
// admin/header.php
session_start();

// Cek Autentikasi untuk semua halaman admin (kecuali login)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page != 'login.php' && !isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Onezzraa Coffee</title>
  <link rel="stylesheet" href="../styles/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1f1c2c, #928DAB);
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .navbar {
      background: rgba(0, 0, 0, 0.85) !important;
      backdrop-filter: blur(10px);
      border-bottom: 2px solid #ffcc00;
    }

    .navbar-brand {
      font-weight: 600;
      color: #ffcc00 !important;
      letter-spacing: 1px;
    }

    .sidebar {
      background: rgba(0, 0, 0, 0.8);
      height: 100vh;
      padding-top: 70px;
      position: fixed;
      left: 0;
      top: 0;
      border-right: 2px solid #ffcc00;
    }

    .sidebar .nav-link {
      color: #ddd;
      font-weight: 500;
      margin: 10px 0;
      transition: 0.3s;
    }

    .sidebar .nav-link:hover {
      color: #ffcc00;
      transform: translateX(5px);
    }

    .sidebar .nav-link.active {
      color: #00ffff;
      font-weight: 600;
    }

    .main-content {
      margin-left: 220px;
      padding: 30px;
    }

    footer {
      text-align: center;
      color: #aaa;
      margin-top: 30px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php"><i class="bi bi-cup-hot-fill"></i> Onezzraa Coffee</a>
    <ul class="navbar-nav ms-auto">
      <?php if (isset($_SESSION['user_logged_in'])): ?>
        <li class="nav-item">
          <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<?php if (isset($_SESSION['user_logged_in'])): ?>
<div class="sidebar">
  <ul class="nav flex-column text-center">
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_page == 'menu.php') ? 'active' : ''; ?>" href="menu.php">
        <i class="bi bi-journal-text"></i> Kelola Menu
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_page == 'ulasan.php') ? 'active' : ''; ?>" href="ulasan.php">
        <i class="bi bi-chat-dots"></i> Kelola Ulasan
      </a>
    </li>
  </ul>
</div>

<main class="main-content">
<?php endif; ?>
