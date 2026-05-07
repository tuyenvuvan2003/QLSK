<?php require_once 'views/layout/header.php'; ?>

<div class="flex justify-between items-center mb-4">
    <h2>Danh sách đăng ký: <?= htmlspecialchars($event['title']) ?></h2>
    <div>
        <a href="index.php?controller=admin&action=export_csv&event_id=<?= $event['id'] ?>" class="btn" style="background: var(--success); width: auto;">Xuất File Excel (CSV)</a>
        <a href="index.php?controller=admin&action=events" class="btn btn-secondary" style="width: auto; margin-left: 0.5rem;">Quay lại</a>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Người đăng ký</th>
                <th>Email</th>
                <th>Số lượng vé</th>
                <th>Ghế</th>
                <th>Tổng Tiền</th>
                <th>Thanh Toán</th>
                <th>Trạng thái</th>
                <th>Ngày đăng ký</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($registrations)): ?>
                <tr><td colspan="6" class="text-center">Chưa có ai đăng ký.</td></tr>
            <?php else: ?>
                <?php foreach($registrations as $reg): ?>
                    <tr>
                        <td><?= $reg['id'] ?></td>
                        <td><?= htmlspecialchars($reg['full_name']) ?></td>
                        <td><?= htmlspecialchars($reg['email']) ?></td>
                        <td><?= $reg['quantity'] ?></td>
                        <td><?= htmlspecialchars($reg['seat_number'] ?? '-') ?></td>
                        <td><?= number_format($reg['total_amount']) ?> VNĐ</td>
                        <td><?= htmlspecialchars($reg['payment_method']) ?></td>
                        <td>
                            <?php if($reg['status'] == 'success'): ?>
                                <span class="badge badge-success">Thành công</span>
                            <?php elseif($reg['status'] == 'checked_in'): ?>
                                <span class="badge" style="background: #3B82F6; color: white;">Đã Check-in</span>
                            <?php else: ?>
                                <span class="badge badge-pending"><?= htmlspecialchars($reg['status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($reg['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'views/layout/footer.php'; ?>
