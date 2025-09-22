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
            <li class="breadcrumb-item active" aria-current="page">Đăng Ký</li>
        </ol>
    </nav>
    <div class="w-75 mx-auto px-5">
        <!-- Flash Messages -->
        <?php if (isset($_SESSION['success_Mess'])): ?>
            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success_Mess']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_Mess']); ?>
        <?php endif; ?>

        <h4 class="text-center">Đăng ký với</h4>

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

        <!-- Registration Form -->
        <form action="/register" method="post">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <!-- Name Input -->
            <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                    id="nameInput"
                    name="name"
                    value="<?= isset($old['name']) ? $this->e($old['name']) : '' ?>"
                    placeholder="Họ và tên"
                    required
                    autofocus>
                <label for="nameInput" class="text-secondary">Họ và tên</label>
                <?php if (isset($errors['name'])) : ?>
                    <div class="invalid-feedback">
                        <?= $this->e($errors['name']) ?>
                    </div>
                <?php endif ?>
            </div>

            <!-- Email Input -->
            <div class="form-floating mb-3">
                <input
                    type="email"
                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    id="emailInput"
                    name="email"
                    value="<?= isset($old['email']) ? $this->e($old['email']) : '' ?>"
                    placeholder="Email"
                    required>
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
                    placeholder="Mật khẩu"
                    required>
                <label for="passInput" class="text-secondary">Mật khẩu</label>
                <?php if (isset($errors['password'])) : ?>
                    <div class="invalid-feedback">
                        <?= $this->e($errors['password']) ?>
                    </div>
                <?php endif ?>
            </div>

            <!-- Confirm Password Input -->
            <div class="form-floating mb-3">
                <input
                    type="password"
                    class="form-control <?= isset($errors['password_confirmation']) ? 'is-invalid' : '' ?>"
                    id="confirmPassInput"
                    name="password_confirmation"
                    placeholder="Nhập lại mật khẩu"
                    required>
                <label for="confirmPassInput" class="text-secondary">Nhập lại mật khẩu</label>
                <?php if (isset($errors['password_confirmation'])) : ?>
                    <div class="invalid-feedback">
                        <?= $this->e($errors['password_confirmation']) ?>
                    </div>
                <?php endif ?>
            </div>

            <!-- Terms & Submit -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label text-secondary small" for="terms">
                        Tôi đồng ý với <a href="#" class="text-decoration-none">Điều khoản dịch vụ</a>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-danger text-light w-100 my-3 py-2">Đăng ký</button>
        </form>

        <!-- Login Link -->
        <p class="text-secondary text-center mt-4">
            Đã có tài khoản?
            <a href="/login" class="text-danger text-decoration-none">Đăng nhập ngay</a>
        </p>
    </div>
</div>
<?php $this->stop() ?>