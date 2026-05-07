<?php require_once 'views/layout/header.php'; ?>

<div class="auth-container">
    <h2>Đăng ký tài khoản</h2>
    
    <?php if(!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="full_name">Họ và tên</label>
            <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="Nguyễn Văn A">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="email@example.com">
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="Tạo mật khẩu (ít nhất 6 ký tự)">
        </div>
        <div class="form-group">
            <label for="confirm_password">Xác nhận mật khẩu</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Nhập lại mật khẩu">
        </div>
        <button type="submit" class="btn">Đăng ký</button>
    </form>
    <p class="text-center mt-4">
        Đã có tài khoản? <a href="index.php?controller=auth&action=login">Đăng nhập</a>
    </p>
</div>

<?php require_once 'views/layout/footer.php'; ?>
