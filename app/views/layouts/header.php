<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 30px; }
        .nav-link.active { font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASEURL; ?>">Siakad Dev</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>/mahasiswa">Data Mahasiswa</a>
        </li>
        <!-- Link Tambah Mahasiswa hanya tampil untuk Admin -->
        <?php if(isset($_SESSION['user_login']) && $_SESSION['user_login']['role'] == 'admin') : ?>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>/mahasiswa/create">Tambah Mahasiswa</a>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Bagian User Profile & Logout -->
      <div class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_login'])) : ?>
          <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">
              Halo, <strong><?= $_SESSION['user_login']['username']; ?></strong> 
              <span class="badge bg-light text-primary ms-1 small"><?= ucfirst($_SESSION['user_login']['role']); ?></span>
            </span>
            <a class="btn btn-outline-light btn-sm shadow-sm" href="<?= BASEURL; ?>/auth/logout" onclick="return confirm('Apakah Anda yakin ingin keluar?');">Logout</a>
          </div>
        <?php else : ?>
          <a class="nav-link" href="<?= BASEURL; ?>/auth/login">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>