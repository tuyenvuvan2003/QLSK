<?php require_once 'views/layout/header.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<div class="events-section" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <h2 style="margin-bottom: 2rem;">Lịch sử giao dịch & Quản lý vé</h2>
    
    <?php if(!empty($success)): ?>
        <div class="alert alert-success mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div style="display: flex; flex-direction: column; gap: 2rem;">
        
        <!-- THÔNG TIN TÀI KHOẢN -->
        <div style="background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <p style="margin: 0; color: var(--text-muted); font-size: 1.1rem;"><strong>Email tài khoản:</strong> <?= htmlspecialchars($user['email']) ?></p>
        </div>

        <!-- LỊCH SỬ VÉ -->
        <div style="background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Lịch sử vé của bạn</h3>
            <?php if (empty($orders)): ?>
                <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                    <p style="font-size: 1.2rem; margin-bottom: 1rem;">Bạn chưa đặt đơn hàng nào.</p>
                    <a href="index.php" class="btn btn-outline">Khám phá sự kiện ngay</a>
                </div>
            <?php else: ?>
                <div class="orders-container" style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach($orders as $order): ?>
                        <div class="order-item" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; display: flex; flex-direction: column; gap: 0.5rem; background: #fff;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <h4 style="margin: 0; color: var(--primary-color); font-size: 1.1rem;"><?= htmlspecialchars($order['title']) ?></h4>
                                    <div style="font-size: 0.9rem; color: #6B7280; margin-top: 0.25rem;">
                                        📅 <?= date('d/m/Y H:i', strtotime($order['event_date'])) ?> | 📍 <?= htmlspecialchars($order['location']) ?>
                                    </div>
                                    <div style="font-size: 0.85rem; color: #4F46E5; font-weight: bold; margin-top: 0.25rem;">
                                        Mã Đơn: <?= htmlspecialchars($order['order_code']) ?>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <p style="margin: 0; font-size: 1rem; font-weight: bold;">Tổng vé: <?= $order['total_quantity'] ?></p>
                                    <p style="margin: 0; font-size: 0.9rem; color: var(--danger); margin-top: 4px;">Tổng tiền: <?= number_format($order['total_amount']) ?> đ</p>
                                </div>
                            </div>
                            
                            <!-- Nút Xem chi tiết -->
                            <button onclick="toggleTickets('<?= md5($order['order_code']) ?>')" class="btn btn-outline" style="margin-top: 1rem; padding: 8px; width: 100%; text-align: center; font-size: 0.9rem; background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 5px;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                <span>Xem chi tiết <?= $order['total_quantity'] ?> vé</span>
                            </button>

                            <!-- Danh sách mã vé (Ẩn mặc định) -->
                            <div id="tickets_<?= md5($order['order_code']) ?>" style="display: none; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-top: 1rem; border-top: 1px dashed #d1d5db; padding-top: 1rem;">
                                <?php foreach($order['tickets'] as $index => $ticket): ?>
                                <?php 
                                    $is_expired = strtotime($order['event_date']) < time();
                                    $ticket_status_text = "";
                                    $ticket_bg = "var(--primary-color)";
                                    $badge_bg = "rgba(255,255,255,0.2)";
                                    
                                    if ($ticket['status'] == 'checked_in') {
                                        $ticket_status_text = "Đã Check-in";
                                        $ticket_bg = "#10B981"; // Green
                                    } elseif ($ticket['status'] == 'cancelled' || $ticket['status'] == 'failed') {
                                        $ticket_status_text = "Bị Hủy";
                                        $ticket_bg = "#EF4444"; // Red
                                    } elseif ($is_expired) {
                                        $ticket_status_text = "Hết hạn";
                                        $ticket_bg = "#9CA3AF"; // Gray
                                        $badge_bg = "rgba(0,0,0,0.15)";
                                    } else {
                                        $ticket_status_text = "Chưa Check-in";
                                    }
                                ?>
                                    <div class="ticket-card" id="ticket_<?= $ticket['id'] ?>" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; position: relative; <?= $is_expired && $ticket['status'] != 'checked_in' ? 'opacity: 0.7;' : '' ?>">
                                        <!-- Header Vé -->
                                        <div style="background: <?= $ticket_bg ?>; color: white; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">
                                            <span style="font-weight: bold; font-size: 0.9rem;">Vé #<?= $index + 1 ?></span>
                                            <span style="background: <?= $badge_bg ?>; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem;"><?= $ticket_status_text ?></span>
                                        </div>
                                        
                                        <!-- Nội dung Vé -->
                                        <div style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                            <!-- QR Code -->
                                            <div style="flex-shrink: 0; background: #fff; padding: 5px; border: 1px dashed #cbd5e1; border-radius: 8px;">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?= urlencode($ticket['qr_code_data']) ?>" crossorigin="anonymous" alt="QR" width="80" height="80" style="display: block;">
                                            </div>
                                            <!-- Info -->
                                            <div style="flex-grow: 1; min-width: 0;">
                                                <h5 style="margin: 0 0 5px 0; font-size: 1rem; color: #1f2937; line-height: 1.2;"><?= htmlspecialchars($order['title']) ?></h5>
                                                <?php if(!empty($ticket['seat_number'])): ?>
                                                    <p style="margin: 0; font-size: 0.9rem; color: #4F46E5; font-weight: bold;">Ghế: <?= htmlspecialchars($ticket['seat_number']) ?></p>
                                                <?php endif; ?>
                                                <p style="margin: 5px 0 0 0; font-size: 0.75rem; color: #6b7280; font-family: monospace; background: #f3f4f6; display: block; padding: 4px 6px; border-radius: 4px; overflow-wrap: break-word; word-wrap: break-word;">Mã: <?= htmlspecialchars($ticket['qr_code_data']) ?></p>
                                            </div>
                                        </div>

                                        <!-- Footer / Download Btn -->
                                        <div data-html2canvas-ignore="true" style="border-top: 1px dashed #e5e7eb; padding: 10px 15px; background: #f9fafb; text-align: center;">
                                            <button onclick="downloadTicket('ticket_<?= $ticket['id'] ?>', '<?= htmlspecialchars($order['title']) ?>_<?= $ticket['seat_number'] ?? ($index+1) ?>')" style="background: transparent; border: none; color: #3b82f6; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px; width: 100%;">
                                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                                Tải Vé Về
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Container cho phân trang Đơn hàng -->
                <div id="orders-pagination" style="display: flex; justify-content: center; gap: 8px; margin-top: 1.5rem;"></div>
            <?php endif; ?>
        </div>
</div>

<style>
    /* Phân trang danh sách vé */
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #374151;
        font-weight: bold;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-family: inherit;
        font-size: 14px;
    }
    .page-btn:hover {
        border-color: #d81b60;
        color: #d81b60;
    }
    .page-btn.active {
        background: #d81b60;
        color: #fff;
        border-color: #d81b60;
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ordersContainer = document.querySelector('.orders-container');
    if (!ordersContainer) return;
    
    const items = ordersContainer.querySelectorAll('.order-item');
    const itemsPerPage = 3; // Hiển thị 3 đơn hàng mỗi trang
    if (items.length <= itemsPerPage) return;
    
    const paginationWrapper = document.getElementById('orders-pagination');
    let currentPage = 1;
    const totalPages = Math.ceil(items.length / itemsPerPage);
    
    function renderPage(page) {
        currentPage = page;
        items.forEach((item, index) => {
            if (index >= (page - 1) * itemsPerPage && index < page * itemsPerPage) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Render pagination buttons
        paginationWrapper.innerHTML = '';
        
        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.className = 'page-btn ' + (i === page ? 'active' : '');
            btn.innerText = i;
            btn.onclick = function() {
                renderPage(i);
                // Scroll to top of orders
                ordersContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            };
            paginationWrapper.appendChild(btn);
        }
        
        // Render Next button (>)
        if (page < totalPages) {
            const nextBtn = document.createElement('button');
            nextBtn.className = 'page-btn';
            nextBtn.innerText = '>';
            nextBtn.onclick = function() {
                renderPage(page + 1);
                ordersContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            };
            paginationWrapper.appendChild(nextBtn);
        }
    }
    
    renderPage(1);
});

function toggleTickets(id) {
    const el = document.getElementById('tickets_' + id);
    if (el.style.display === 'none') {
        el.style.display = 'grid';
    } else {
        el.style.display = 'none';
    }
}

function downloadTicket(ticketId, filename) {
    const ticketElement = document.getElementById(ticketId);
    
    html2canvas(ticketElement, {
        scale: 2, // Hi-res
        useCORS: true,
        allowTaint: true,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'Ve_' + filename + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}
</script>

<?php require_once 'views/layout/footer.php'; ?>
