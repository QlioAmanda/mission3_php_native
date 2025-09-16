<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>M3 CI4 - Sistem Akademik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('/assets/css/custom.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg,#0d6efd,#6610f2);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">M3CI4</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(session()->get('logged_in')): ?>
          <?php if(session()->get('role') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/students') ?>">Kelola Mahasiswa</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/courses') ?>">Kelola Mata Kuliah</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/takes') ?>">Daftar KRS</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/courses') ?>">Daftar Mata Kuliah</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/takes') ?>">KRS Saya</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if(session()->get('logged_in')): ?>
          <li class="nav-item"><span class="nav-link">Halo, <?= esc(session()->get('full_name')) ?></span></li>
          <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-light text-white ms-2" href="<?= base_url('/logout') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('/login') ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <?= isset($page) ? $page : '' ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
