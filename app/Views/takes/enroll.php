<div class="container py-4">
  <h3 class="mb-4">Tambah Mata Kuliah</h3>

  <form method="post" action="<?= base_url('/takes/store') ?>">
    <div class="mb-3">
      <label for="course_id" class="form-label">Pilih Mata Kuliah</label>
      <select name="course_id" id="course_id" class="form-select" required>
        <option value="">-- Pilih Mata Kuliah --</option>
        <?php foreach ($courses as $course): ?>
          <option value="<?= $course['course_id'] ?>"><?= esc($course['course_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="semester" class="form-label">Semester</label>
      <input type="text" name="semester" id="semester" value="<?= date('Y') ?>-1" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= base_url('/takes') ?>" class="btn btn-secondary">Kembali</a>
  </form>
</div>
