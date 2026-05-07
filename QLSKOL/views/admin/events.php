<?php require_once 'views/layout/header.php'; ?>

<style>
.admin-search-form {
    display: flex;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    border-radius: 50px;
    overflow: hidden;
    background: white;
    border: 1px solid #e5e7eb;
}
.admin-search-form input {
    border: none;
    padding: 0.6rem 1.2rem;
    outline: none;
    width: 250px;
    font-size: 0.95rem;
}
.admin-search-form button {
    background: #f9fafb;
    border: none;
    padding: 0.6rem 1.2rem;
    color: #4b5563;
    cursor: pointer;
    border-left: 1px solid #e5e7eb;
    transition: all 0.2s;
}
.admin-search-form button:hover {
    background: #f3f4f6;
    color: var(--primary-color);
}
.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    color: white;
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}
.btn-view { background: #3B82F6; }
.btn-edit { background: #10B981; }
.btn-delete { background: #EF4444; }
.admin-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}
.admin-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    padding: 1rem;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #e2e8f0;
}
.admin-table td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
}
.admin-table tr:last-child td {
    border-bottom: none;
}
.admin-table tr:hover {
    background: #f8fafc;
}
</style>

<div style="max-width: 1200px; margin: 0 auto;">
    <div class="flex justify-between items-center mb-6">
        <h2 style="font-size: 1.8rem; color: #1f2937; margin: 0;">Quản lý Sự kiện</h2>
        <div style="display: flex; gap: 15px; align-items: center;">
            <form method="GET" action="index.php" class="admin-search-form">
                <input type="hidden" name="controller" value="admin">
                <input type="hidden" name="action" value="events">
                <input type="text" name="search" placeholder="Tìm tên sự kiện..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button type="submit" title="Tìm kiếm">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
            <a href="index.php?controller=admin&action=create_event" class="btn" style="width: auto; padding: 0.6rem 1.2rem; border-radius: 50px; background: #10B981; color: white; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3); transition: background 0.2s;" onmouseover="this.style.background='#059669';" onmouseout="this.style.background='#10B981';">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Thêm Mới
            </a>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">ID</th>
                    <th style="width: 100px;">Hình ảnh</th>
                    <th>Thông tin sự kiện</th>
                    <th style="width: 180px;">Thời gian tổ chức</th>
                    <th style="width: 100px; text-align: center;">Sức chứa</th>
                    <th style="width: 140px; text-align: center;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($events)): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 3rem; color: #64748b;">Không tìm thấy sự kiện nào.</td></tr>
                <?php else: ?>
                    <?php foreach($events as $ev): ?>
                        <tr>
                            <td style="text-align: center; font-weight: 500; color: #94a3b8;">#<?= $ev['id'] ?></td>
                            <td>
                                <?php $banner_src = strpos($ev['banner_image'], 'http') === 0 ? $ev['banner_image'] : 'assets/uploads/' . $ev['banner_image']; ?>
                                <img src="<?= htmlspecialchars($banner_src) ?>" alt="banner" style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onerror="this.src='https://via.placeholder.com/80x50'">
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; font-size: 1.05rem; margin-bottom: 4px;"><?= htmlspecialchars($ev['title']) ?></div>
                                <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; background: #f1f5f9; color: #64748b; font-size: 0.75rem; font-weight: 500;"><?= htmlspecialchars($ev['category']) ?></span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px; color: #475569; font-size: 0.9rem;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <?= date('d/m/Y', strtotime($ev['event_date'])) ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px; color: #64748b; font-size: 0.85rem; margin-top: 4px;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <?= date('H:i', strtotime($ev['event_date'])) ?>
                                </div>
                            </td>
                            <td style="text-align: center; font-weight: 600; color: #3b82f6;">
                                <?= $ev['capacity'] ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="index.php?controller=admin&action=registrations&event_id=<?= $ev['id'] ?>" class="btn-action btn-view" title="Xem danh sách đăng ký">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </a>
                                    <a href="index.php?controller=admin&action=edit_event&id=<?= $ev['id'] ?>" class="btn-action btn-edit" title="Sửa sự kiện">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="index.php?controller=admin&action=delete_event&id=<?= $ev['id'] ?>" class="btn-action btn-delete" title="Xóa sự kiện" onclick="return confirm('Bạn có chắc chắn muốn xóa sự kiện này không?');">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
