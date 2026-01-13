<?php
include 'header.php';
include '../koneksi.php';

// Hitung Statistik
$total_menu = $koneksi->query("SELECT COUNT(*) as total FROM menu")->fetch_assoc()['total'];
$total_ulasan = $koneksi->query("SELECT COUNT(*) as total FROM ulasan")->fetch_assoc()['total'];
?>

<div class="container text-light">
  <div class="text-center mb-5">
    <h1 class="fw-bold"><i class="bi bi-speedometer2"></i> Dashboard Admin</h1>
    <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> 👋</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow-lg text-white" style="background: linear-gradient(135deg, #007bff, #00aaff);">
        <div class="card-body text-center">
          <i class="bi bi-cup-hot fs-1 mb-3"></i>
          <h5>Total Menu</h5>
          <h2 class="fw-bold"><?php echo $total_menu; ?></h2>
          <a href="menu.php" class="btn btn-light btn-sm mt-3">Lihat Detail</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow-lg text-white" style="background: linear-gradient(135deg, #28a745, #6ddc8b);">
        <div class="card-body text-center">
          <i class="bi bi-chat-dots fs-1 mb-3"></i>
          <h5>Total Ulasan</h5>
          <h2 class="fw-bold"><?php echo $total_ulasan; ?></h2>
          <a href="ulasan.php" class="btn btn-light btn-sm mt-3">Lihat Detail</a>
        </div>
      </div>
    </div>
  </div>
</div> 

<?php include 'footer.php'; ?>
