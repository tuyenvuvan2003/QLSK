<?php require_once 'views/layout/header.php'; ?>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="flex justify-between items-center mb-6">
        <h2 style="font-size: 1.8rem; color: #1f2937; font-weight: bold;">Thống kê Hệ thống</h2>
        <div>
            <a href="index.php?controller=admin&action=checkin" class="btn" style="width: auto; padding: 0.5rem 1.2rem; background: linear-gradient(135deg, #10B981, #059669); box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.4); display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; border-radius: 8px; font-weight: 500;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Quét QR Check-in
            </a>
        </div>
    </div>

    <!-- 4 Stat Cards as Links -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 2rem;">
        <!-- Card 1: Revenue -->
        <a href="index.php?controller=admin&action=revenue" style="text-decoration: none; display: block; transition: transform 0.2s; border-radius: 16px;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="background: linear-gradient(135deg, #4F46E5, #3B82F6); color: white; border-radius: 16px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3); position: relative; overflow: hidden; height: 100%;">
                <div style="position: absolute; right: -20px; top: -20px; opacity: 0.2;">
                    <svg width="120" height="120" fill="currentColor" viewBox="0 0 20 20"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                </div>
                <h3 style="font-size: 1rem; font-weight: 500; margin-bottom: 8px; opacity: 0.9;">Tổng Doanh thu</h3>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($totalRevenue) ?> đ</div>
                <div style="margin-top: 15px; font-size: 0.85rem; display: flex; align-items: center; gap: 4px; opacity: 0.8;">
                    Xem chi tiết <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>

        <!-- Card 2: Users -->
        <a href="index.php?controller=admin&action=top_customers" style="text-decoration: none; display: block; transition: transform 0.2s; border-radius: 16px;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="background: linear-gradient(135deg, #EC4899, #DB2777); color: white; border-radius: 16px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(236, 72, 153, 0.3); position: relative; overflow: hidden; height: 100%;">
                <div style="position: absolute; right: -20px; top: -20px; opacity: 0.2;">
                    <svg width="120" height="120" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                </div>
                <h3 style="font-size: 1rem; font-weight: 500; margin-bottom: 8px; opacity: 0.9;">Tổng Khách hàng</h3>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($totalUsers) ?></div>
                <div style="margin-top: 15px; font-size: 0.85rem; display: flex; align-items: center; gap: 4px; opacity: 0.8;">
                    Xem Top VIP <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>

        <!-- Card 3: Tickets -->
        <a href="index.php?controller=admin&action=tickets" style="text-decoration: none; display: block; transition: transform 0.2s; border-radius: 16px;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="background: linear-gradient(135deg, #10B981, #059669); color: white; border-radius: 16px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); position: relative; overflow: hidden; height: 100%;">
                <div style="position: absolute; right: -20px; top: -20px; opacity: 0.2;">
                    <svg width="120" height="120" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                </div>
                <h3 style="font-size: 1rem; font-weight: 500; margin-bottom: 8px; opacity: 0.9;">Tổng vé đã cấp</h3>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($totalTickets) ?></div>
                <div style="margin-top: 15px; font-size: 0.85rem; display: flex; align-items: center; gap: 4px; opacity: 0.8;">
                    Kiểm soát Danh sách Vé <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>

        <!-- Card 4: Events -->
        <a href="index.php?controller=admin&action=event_stats" style="text-decoration: none; display: block; transition: transform 0.2s; border-radius: 16px;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="background: linear-gradient(135deg, #F59E0B, #D97706); color: white; border-radius: 16px; padding: 24px; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3); position: relative; overflow: hidden; height: 100%;">
                <div style="position: absolute; right: -20px; top: -20px; opacity: 0.2;">
                    <svg width="120" height="120" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
                </div>
                <h3 style="font-size: 1rem; font-weight: 500; margin-bottom: 8px; opacity: 0.9;">Tổng Sự kiện</h3>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($totalEvents) ?></div>
                <div style="margin-top: 15px; font-size: 0.85rem; display: flex; align-items: center; gap: 4px; opacity: 0.8;">
                    Báo cáo Lấp đầy <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Ranking Table Section -->
    <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #f3f4f6; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.3rem; color: #1f2937; font-weight: bold;">Bảng Xếp Hạng Sự Kiện (Bán Chạy Nhất)</h3>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; color: #475569; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 16px; font-weight: 600; text-align: center; width: 60px;">Top</th>
                        <th style="padding: 16px; font-weight: 600;">Tên Sự Kiện</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center;">Số Vé Đã Bán</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center;">Tổng Số Ghế</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center;">Tỷ Lệ Lấp Đầy</th>
                        <th style="padding: 16px; font-weight: 600; text-align: right;">Doanh Thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($detailedStats)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 24px; color: #64748b;">Chưa có dữ liệu sự kiện</td></tr>
                    <?php else: ?>
                        <?php $rank = 1; foreach(array_slice($detailedStats, 0, 10) as $stat): 
                            $sold = $stat['tickets_sold'] ?? 0;
                            $capacity = $stat['capacity'] ?? 1; // avoid division by zero
                            $percent = $capacity > 0 ? round(($sold / $capacity) * 100, 1) : 0;
                            
                            $rankColor = '#64748b';
                            if ($rank == 1) $rankColor = '#F59E0B'; // Gold
                            elseif ($rank == 2) $rankColor = '#94A3B8'; // Silver
                            elseif ($rank == 3) $rankColor = '#B45309'; // Bronze
                        ?>
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                <td style="padding: 16px; text-align: center; font-weight: bold; color: <?= $rankColor ?>; font-size: 1.1rem;">
                                    #<?= $rank ?>
                                </td>
                                <td style="padding: 16px; font-weight: 500; color: #1e293b;"><?= htmlspecialchars($stat['title']) ?></td>
                                <td style="padding: 16px; text-align: center; font-weight: bold; color: #3B82F6;"><?= number_format($sold) ?></td>
                                <td style="padding: 16px; text-align: center; color: #64748b;"><?= number_format($stat['capacity']) ?></td>
                                <td style="padding: 16px; text-align: center;">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                        <div style="width: 60px; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                                            <div style="height: 100%; width: <?= min(100, $percent) ?>%; background: <?= $percent >= 80 ? '#10B981' : '#3B82F6' ?>;"></div>
                                        </div>
                                        <span style="font-size: 0.9rem; color: #475569; font-weight: 500;"><?= $percent ?>%</span>
                                    </div>
                                </td>
                                <td style="padding: 16px; text-align: right; font-weight: bold; color: #10B981;">+<?= number_format($stat['revenue'] ?? 0) ?> đ</td>
                            </tr>
                        <?php $rank++; endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
