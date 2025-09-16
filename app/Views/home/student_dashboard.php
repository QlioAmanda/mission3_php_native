<div class="row">
  <div class="col-md-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h4>Halo, <?= esc(session()->get('full_name')) ?></h4>
        <p>NIM: <?= esc($student['nim'] ?? '-') ?> • Program Studi: <?= esc($student['major'] ?? 'Teknik Informatika ') ?></p>
        <a href="<?= base_url('/takes/enroll') ?>" class="btn btn-success btn-sm">Ambil Mata Kuliah (KRS)</a>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Mata Kuliah yang Diambil</h5>
        <?php if(empty($enrolled)): ?>
          <p class="text-muted">Belum ada mata kuliah yang diambil.</p>
        <?php else: ?>
          <ul class="list-group">
            <?php foreach($enrolled as $e): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= esc($e['course_name']) ?> <span class="badge bg-primary rounded-pill"><?= esc($e['credits']) ?> SKS</span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h6>Detail Akun</h6>
        <p><strong>Nama:</strong> <?= esc(session()->get('full_name')) ?><br>
           <strong>Username:</strong> <?= esc(session()->get('username')) ?></p>
      </div>
    </div>
  </div>
</div>
