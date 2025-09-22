<?php $this->layout("layouts/default", ["title" => APPNAME]) ?>

<?php $this->start("page") ?>
<style>
  .divider-line {
    border-bottom: 1px solid #dee2e6;
    height: 0.5rem;
    flex-grow: 1;
  }
</style>
<div class="container py-5" style="margin-top: 57px;">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/home">Trang chủ</a></li>
      <li class="breadcrumb-item active" aria-current="page">Đăng nhập</li>
    </ol>
  </nav>
  <div class="row">
    <div class="col">
      <!-- FLASH SUCCESS MESSAGE -->
      <?php if (isset($_SESSION['success_Mess'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $this->e($_SESSION['success_Mess']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_Mess']); ?>
      <?php endif; ?>

      <!-- FLASH ERROR MESSAGE -->
      <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <ul class="mb-0">
            <?php foreach ($_SESSION['errors'] as $error): ?>
              <li><?= $this->e($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['errors']); ?>
      <?php endif; ?>

      <div class="w-75 mx-auto px-5">
        <!-- Flash Messages -->
        <?php if (isset($_SESSION['success_Mess'])): ?>
          <div class="alert alert-primary alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success_Mess']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          <?php unset($_SESSION['success_Mess']); ?>
        <?php endif; ?>

        <div class="login-logo text-center">
                <img src="../img/image.png" alt="CellphoneS Logo" style="width: 100px;">
            </div>

        <h4 class="text-center">Đăng nhập với</h4>

        <!-- Social Buttons -->
        <div class="text-center mt-4">
          <button class="btn btn-social btn-google me-2">
            <img src="img/image45.93ceca6.png" width="20px" alt="Google"> Google
          </button>
          <button class="btn btn-social btn-zalo">
            <img src="img/Logo-Zalo-Arc.a36365b.png" width="20px" alt="Zalo"> Zalo
          </button>
        </div>

        <!-- Divider -->
        <div class="d-flex align-items-center gap-2 mb-4 mt-5">
          <div class="divider-line"></div>
          <span class="fs-6">hoặc</span>
          <div class="divider-line"></div>
        </div>

        <!-- Login Form -->
        <form action="/login" method="post">
          <!-- Email Input -->
          <div class="form-floating mb-3">
            <input
              type="email"
              class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
              id="emailInput"
              name="email"
              value="<?= isset($old['email']) ? $this->e($old['email']) : '' ?>"
              placeholder="EMAIL"
              required
              autofocus>
            <label for="emailInput" class="text-secondary">Email</label>
            <?php if (isset($errors['email'])) : ?>
              <div class="invalid-feedback">
                <?= $this->e($errors['email']) ?>
              </div>
            <?php endif ?>
          </div>

          <!-- Password Input -->
          <div class="form-floating mb-3">
            <input
              type="password"
              class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
              id="passInput"
              name="password"
              placeholder="MẬT KHẨU"
              required>
            <label for="passInput" class="text-secondary">Mật khẩu</label>
            <?php if (isset($errors['password'])) : ?>
              <div class="invalid-feedback">
                <?= $this->e($errors['password']) ?>
              </div>
            <?php endif ?>
          </div>

          <!-- Remember & Forgot -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="rememberMe">
              <label class="form-check-label text-secondary small" for="rememberMe">Ghi nhớ tôi</label>
            </div>
            <a href="#" class="text-decoration-none small text-secondary">Quên mật khẩu?</a>
          </div>

          <button type="submit" class="btn btn-danger text-light w-100 my-3 py-2">Đăng nhập</button>
        </form>

        <!-- Registration Link -->
        <p class="text-secondary text-center mt-4">
          Bạn chưa có tài khoản?
          <a href="/register" class="text-danger text-decoration-none">Đăng ký ngay</a>
        </p>
      </div>
    </div>
  </div>
</div>
<?php $this->stop() ?>