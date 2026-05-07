<?php
// Header
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WYEND - Event Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px;">
                <a href="index.php" class="nav-logo" style="display: flex; align-items: center; text-decoration: none;">
                    <img src="assets/images/logo.png" alt="WYEND Logo" style="height: 45px; object-fit: contain;" onerror="this.outerHTML='<span style=\'font-size: 1.6rem; font-weight: 800; color: var(--primary-color); letter-spacing: 1px;\'>WYEND</span>'">
                </a>
                <span style="font-size: 0.65rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Trải Nghiệm Khác Biệt</span>
            </div>

            <!-- Search Bar in Header -->
            <form method="GET" action="index.php" style="flex: 1; max-width: 400px; margin: 0 20px; position: relative; display: flex;">
                <input type="hidden" name="controller" value="event">
                <input type="hidden" name="action" value="index">
                <input type="text" name="search" placeholder="Tìm kiếm sự kiện..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" style="width: 100%; padding: 10px 45px 10px 20px; border-radius: 50px; border: 1px solid var(--border-color); background: #f9f9f9; outline: none; transition: all 0.3s; font-family: inherit;">
                <button type="submit" style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: var(--primary-color); color: white; border: none; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s;">🔍</button>
            </form>

            <div class="nav-links">
                <a href="index.php">Trang chủ</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a href="index.php?controller=admin&action=dashboard">Thống kê</a>
                        <a href="index.php?controller=admin&action=events">Sự kiện</a>
                        <a href="index.php?controller=admin&action=banners">Banners</a>
                        <a href="index.php?controller=auth&action=logout" class="btn-logout">Đăng xuất</a>
                    <?php else: ?>
                        <a href="index.php?controller=auth&action=profile">Lịch sử giao dịch</a>
                        <a href="index.php?controller=auth&action=logout" class="btn-logout">Đăng xuất (<?= htmlspecialchars($_SESSION['full_name']) ?>)</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="index.php?controller=auth&action=login" class="btn-login">Đăng nhập</a>
                    <a href="index.php?controller=auth&action=register" class="btn-register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="main-content">
