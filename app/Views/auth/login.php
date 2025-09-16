<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="card-title text-center mb-3">Login Sistem Akademik</h3>
        <form action="<?= base_url('/login/attempt') ?>" method="post">
          <div class="mb-3">
            <label>Username</label>
            <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="d-grid gap-2">
            <button class="btn btn-primary">Masuk</button>
          </div>
        </form>
        <hr>
        <p class="text-muted small">Admin: admin / admin123 • Student: student1 / student123</p>
      </div>
    </div>
  </div>
</div>
