<!-- app/Views/students/create.php -->
<div class="container mt-4">
    <h2>Tambah Mahasiswa</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/students/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="user_id" class="form-label">Pilih User</label>
            <select name="user_id" id="user_id" class="form-select" required>
                <option value="">-- pilih user --</option>
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['user_id'] ?>">
                        <?= $user['username'] ?> (<?= $user['full_name'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" name="nim" id="nim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="entry_year" class="form-label">Tahun Masuk</label>
            <input type="number" name="entry_year" id="entry_year" class="form-control" min="2000" max="2099" required>
        </div>

        <div class="mb-3">
            <label for="major" class="form-label">Program Studi</label>
            <input type="text" name="major" id="major" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
