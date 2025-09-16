<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Daftar Mata Kuliah</h4>
  <?php if(session()->get('role') === 'admin'): ?>
    <a href="<?= base_url('/courses/create') ?>" class="btn btn-primary btn-sm">Tambah Mata Kuliah</a>
  <?php endif; ?>
</div>

<table class="table table-striped">
  <thead><tr><th>#</th><th>Code</th><th>Nama</th><th>SKS</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php foreach($courses as $c): ?>
      <tr>
        <td><?= $c['course_id'] ?></td>
        <td><?= esc($c['code']) ?></td>
        <td><?= esc($c['course_name']) ?></td>
        <td><?= esc($c['credits']) ?></td>
        <td>
          <?php if(session()->get('role') === 'admin'): ?>
            <a href="<?= base_url('/courses/edit/'.$c['course_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= base_url('/courses/delete/'.$c['course_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
          <?php else: ?>
            <a href="<?= base_url('/takes/enroll') ?>" class="btn btn-sm btn-success">Ambil</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
