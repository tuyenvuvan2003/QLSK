<?php require_once 'views/layout/header.php'; ?>

<div class="auth-container" style="max-width: 500px;">
    <h2>Check-in QR Code</h2>
    <p class="text-center text-muted mb-4">Sử dụng máy quét hoặc nhập mã QR Code của vé để check-in khách hàng.</p>
    
    <?= $msg ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="qr_code">Mã QR Data</label>
            <input type="text" id="qr_code" name="qr_code" class="form-control" required autofocus placeholder="Nhấn vào đây để quét...">
        </div>
        <button type="submit" class="btn" style="background: var(--success);">Xác nhận Check-in</button>
        <a href="index.php?controller=admin&action=dashboard" class="btn btn-secondary mt-4">Quay lại Dashboard</a>
    </form>
</div>

<?php require_once 'views/layout/footer.php'; ?>
