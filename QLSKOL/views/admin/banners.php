<?php require_once 'views/layout/header.php'; ?>

<style>
.banner-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 2rem;
}
.banner-item {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    position: relative;
}
.banner-item img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
}
.banner-info {
    padding: 15px;
}
</style>

<div style="max-width: 1200px; margin: 0 auto;">
    <div class="flex justify-between items-center mb-6">
        <h2 style="font-size: 1.8rem; color: #1f2937; margin: 0;">Quản lý Banner (Slider Trang chủ)</h2>
    </div>

    <!-- Form Add Banner -->
    <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 2rem;">
        <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: #374151;">Thêm Banner mới</h3>
        <form action="index.php?controller=admin&action=create_banner" method="POST" enctype="multipart/form-data" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
            
            <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                <label for="banner_file">Tải ảnh lên</label>
                <input type="file" id="banner_file" name="banner_file" class="form-control" accept="image/*">
            </div>

            <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                <label for="image_url">Hoặc nhập Link ảnh (URL)</label>
                <input type="url" id="image_url" name="image_url" class="form-control" placeholder="https://...">
            </div>

            <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                <label for="event_id">Gắn vào Sự kiện (Khi click vào Banner)</label>
                <select id="event_id" name="event_id" class="form-control">
                    <option value="">-- Không gắn sự kiện --</option>
                    <?php foreach($events as $ev): ?>
                        <option value="<?= $ev['id'] ?>"><?= htmlspecialchars($ev['title']) ?> (<?= date('d/m/Y', strtotime($ev['event_date'])) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn" style="padding: 0.6rem 1.5rem; border-radius: 8px;">Thêm Banner</button>
        </form>
    </div>

    <!-- List Banners -->
    <h3 style="margin-bottom: 1rem; color: #374151;">Danh sách Banner hiện tại</h3>
    <?php if(empty($banners)): ?>
        <p style="color: #6b7280; text-align: center; padding: 3rem; background: white; border-radius: 12px;">Chưa có Banner nào được thêm.</p>
    <?php else: ?>
        <div class="banner-grid">
            <?php foreach($banners as $banner): ?>
                <div class="banner-item">
                    <?php $imgSrc = strpos($banner['image_url'], 'http') === 0 ? $banner['image_url'] : 'assets/uploads/' . $banner['image_url']; ?>
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Banner">
                    <div class="banner-info">
                        <?php if($banner['event_id']): ?>
                            <div style="font-size: 0.9rem; color: #10B981; font-weight: bold; margin-bottom: 5px; display: flex; align-items: center; gap: 5px;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"/></svg>
                                <?= htmlspecialchars($banner['event_title']) ?>
                            </div>
                        <?php else: ?>
                            <div style="font-size: 0.9rem; color: #6b7280; font-style: italic; margin-bottom: 5px;">Không gắn sự kiện</div>
                        <?php endif; ?>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px solid #f3f4f6; padding-top: 10px;">
                            <span style="font-size: 0.8rem; color: #9ca3af;">Ngày thêm: <?= date('d/m/Y', strtotime($banner['created_at'])) ?></span>
                            <div>
                                <a href="index.php?controller=admin&action=edit_banner&id=<?= $banner['id'] ?>" class="btn" style="background: #3B82F6; padding: 4px 10px; width: auto; border-radius: 6px; font-size: 0.85rem; margin-right: 5px;">Sửa</a>
                                <a href="index.php?controller=admin&action=delete_banner&id=<?= $banner['id'] ?>" class="btn" style="background: #EF4444; padding: 4px 10px; width: auto; border-radius: 6px; font-size: 0.85rem;" onclick="return confirm('Xóa banner này?');">Xóa</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'views/layout/footer.php'; ?>
