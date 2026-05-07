<?php require_once 'views/layout/header.php'; ?>

<div class="auth-container" style="max-width: 600px;">
    <h2>Sửa Sự kiện</h2>
    
    <?php if(!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Tên sự kiện</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($event['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="category">Danh mục</label>
            <select id="category" name="category" class="form-control" required>
                <option value="IT" <?= $event['category'] === 'IT' ? 'selected' : '' ?>>IT & Công nghệ</option>
                <option value="Music" <?= $event['category'] === 'Music' ? 'selected' : '' ?>>Âm nhạc</option>
                <option value="Workshop" <?= $event['category'] === 'Workshop' ? 'selected' : '' ?>>Hội thảo</option>
                <option value="Other" <?= $event['category'] === 'Other' ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>

        <div class="form-group">
            <label for="event_date">Ngày giờ tổ chức</label>
            <input type="datetime-local" id="event_date" name="event_date" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['event_date'])) ?>" required>
        </div>

        <div class="form-group">
            <label for="location">Địa điểm</label>
            <input type="text" id="location" name="location" class="form-control" value="<?= htmlspecialchars($event['location']) ?>" required>
        </div>

        <div class="form-group">
            <label for="capacity">Số lượng người tham gia tối đa</label>
            <input type="number" id="capacity" name="capacity" class="form-control" required min="1" value="<?= $event['capacity'] ?>">
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label for="price_vip">Giá vé VIP (Ghế đầu)</label>
                <input type="number" id="price_vip" name="price_vip" class="form-control" required min="0" value="<?= $event['price_vip'] ?? 0 ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="price_normal">Giá vé Thường (Ghế giữa)</label>
                <input type="number" id="price_normal" name="price_normal" class="form-control" required min="0" value="<?= $event['price_normal'] ?? 0 ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="price_economy">Giá vé Tiết kiệm (Ghế cuối)</label>
                <input type="number" id="price_economy" name="price_economy" class="form-control" required min="0" value="<?= $event['price_economy'] ?? 0 ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="trailer_url">Link Trailer YouTube (Tùy chọn)</label>
            <input type="url" id="trailer_url" name="trailer_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." value="<?= htmlspecialchars($event['trailer_url'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="banner">Ảnh Banner (Bỏ trống nếu không đổi)</label>
            <input type="file" id="banner" name="banner" class="form-control" accept="image/*">
            <?php if(!empty($event['banner_image'])): ?>
                <?php $banner_src = strpos($event['banner_image'], 'http') === 0 ? $event['banner_image'] : 'assets/uploads/' . $event['banner_image']; ?>
                <img src="<?= htmlspecialchars($banner_src) ?>" alt="Current Banner" style="max-height: 100px; margin-top: 10px; border-radius: 4px;">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Mô tả chi tiết</label>
            <textarea id="description" name="description" class="form-control" rows="5" required><?= htmlspecialchars($event['description']) ?></textarea>
        </div>

        <button type="submit" class="btn">Lưu thay đổi</button>
        <a href="index.php?controller=admin&action=events" class="btn btn-secondary mt-4">Hủy</a>
    </form>
</div>

<?php require_once 'views/layout/footer.php'; ?>
