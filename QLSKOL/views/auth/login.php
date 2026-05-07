<?php require_once 'views/layout/header.php'; ?>

<div class="auth-container">
    <h2>Đăng nhập</h2>
    
    <?php if(!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="Nhập email...">
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="Nhập mật khẩu...">
        </div>
        <button type="submit" class="btn">Đăng nhập</button>
    </form>
    <p class="text-center mt-4">
        Chưa có tài khoản? <a href="index.php?controller=auth&action=register">Đăng ký ngay</a>
    </p>
</div>

<?php require_once 'views/layout/footer.php'; ?>
