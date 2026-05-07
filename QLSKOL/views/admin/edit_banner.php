<?php require_once 'views/layout/header.php'; ?>

<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
        <a href="index.php?controller=admin&action=banners" style="color: #6b7280; text-decoration: none; display: flex; align-items: center; gap: 5px;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Quay lại
        </a>
        <h2 style="margin: 0; color: #1f2937;">Chỉnh sửa Banner</h2>
    </div>

    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <!-- Current Image Preview -->
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: bold; color: #374151;">Ảnh Banner Hiện Tại</label>
            <?php $imgSrc = strpos($banner['image_url'], 'http') === 0 ? $banner['image_url'] : 'assets/uploads/' . $banner['image_url']; ?>
            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Banner Preview" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;">
        </div>

        <form action="index.php?controller=admin&action=edit_banner&id=<?= $banner['id'] ?>" method="POST" enctype="multipart/form-data">
            
            <div style="background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px dashed #d1d5db;">
                <p style="margin-top: 0; color: #6b7280; font-size: 0.9rem;">Nếu bạn muốn đổi ảnh khác, hãy tải lên hoặc nhập URL mới. Nếu để trống, ảnh cũ sẽ được giữ nguyên.</p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                        <label for="banner_file">Tải ảnh mới lên</label>
                        <input type="file" id="banner_file" name="banner_file" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                        <label for="image_url">Hoặc nhập Link ảnh (URL)</label>
                        <input type="url" id="image_url" name="image_url" class="form-control" placeholder="https://...">
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label for="event_id" style="font-weight: bold;">Gắn vào Sự kiện (Khi người dùng click vào Banner)</label>
                <select id="event_id" name="event_id" class="form-control" style="font-size: 1.1rem; padding: 12px;">
                    <option value="">-- Không gắn sự kiện --</option>
                    <?php foreach($events as $ev): ?>
                        <option value="<?= $ev['id'] ?>" <?= $banner['event_id'] == $ev['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ev['title']) ?> (<?= date('d/m/Y', strtotime($ev['event_date'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 1.1rem; border-radius: 8px;">Cập nhật Banner</button>
        </form>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
