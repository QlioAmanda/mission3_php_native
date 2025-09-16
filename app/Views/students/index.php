<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Data Mahasiswa</h4>
  <a href="<?= base_url('/students/create') ?>" class="btn btn-primary btn-sm">Tambah Mahasiswa</a>
</div>

<table class="table table-hover">
  <thead><tr><th>#</th><th>NIM</th><th>Nama</th><th>Angkatan</th><th>Program</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php foreach($students as $s): ?>
      <tr>
        <td><?= $s['student_id'] ?></td>
        <td><?= esc($s['nim']) ?></td>
        <td><?= esc($s['full_name']) ?></td>
        <td><?= esc($s['entry_year']) ?></td>
        <td><?= esc($s['major']) ?></td>
        <td>
          <a href="<?= base_url('/students/delete/'.$s['student_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus mahasiswa ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
