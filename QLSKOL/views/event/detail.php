<?php require_once 'views/layout/header.php'; ?>

<div class="event-hero" id="hero-container" style="position: relative; overflow: hidden; cursor: pointer; background: #000;">
    <?php $banner_src = strpos($event['banner_image'], 'http') === 0 ? $event['banner_image'] : 'assets/uploads/' . $event['banner_image']; ?>
    <img id="hero-image" src="<?= htmlspecialchars($banner_src) ?>" alt="<?= htmlspecialchars($event['title']) ?>" onerror="this.src='https://via.placeholder.com/1200x400?text=Event+Banner'" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.4s ease-in-out; position: relative; z-index: 2;">
    
    <?php 
        $yt_id = '';
        if(!empty($event['trailer_url']) && preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $event['trailer_url'], $matches)) {
            $yt_id = $matches[1];
        }
    ?>
    
    <?php if($yt_id): ?>
        <div id="hero-video-container" style="position: absolute; top: -50%; left: 0; width: 100%; height: 200%; z-index: 1; opacity: 0; transition: opacity 0.4s ease-in-out; pointer-events: none;">
            <iframe id="hero-video" width="100%" height="100%" src="https://www.youtube.com/embed/<?= $yt_id ?>?enablejsapi=1&mute=1&controls=0&modestbranding=1&loop=1&playlist=<?= $yt_id ?>&rel=0&showinfo=0&iv_load_policy=3" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
        
        <div style="position: absolute; bottom: 20px; right: 20px; z-index: 3; background: rgba(0,0,0,0.6); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; pointer-events: none;">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            Di chuột để xem Trailer
        </div>

        <script>
            let ytPlayerReady = false;
            let ytPlayer;

            // Load YouTube API
            if (typeof YT === 'undefined' || typeof YT.Player === 'undefined') {
                const tag = document.createElement('script');
                tag.src = "https://www.youtube.com/iframe_api";
                const firstScriptTag = document.getElementsByTagName('script')[0];
                firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
            }

            function onYouTubeIframeAPIReady() {
                ytPlayer = new YT.Player('hero-video', {
                    events: {
                        'onReady': () => { ytPlayerReady = true; }
                    }
                });
            }

            const heroContainer = document.getElementById('hero-container');
            const heroImage = document.getElementById('hero-image');
            const heroVideoContainer = document.getElementById('hero-video-container');

            heroContainer.addEventListener('mouseenter', () => {
                if (ytPlayerReady) {
                    heroImage.style.opacity = '0';
                    heroVideoContainer.style.opacity = '1';
                    ytPlayer.playVideo();
                }
            });

            heroContainer.addEventListener('mouseleave', () => {
                if (ytPlayerReady) {
                    heroImage.style.opacity = '1';
                    heroVideoContainer.style.opacity = '0';
                    ytPlayer.pauseVideo();
                }
            });
        </script>
    <?php endif; ?>
</div>

<div class="event-details-layout">
    <div class="event-main-info">
        <span class="badge badge-success"><?= htmlspecialchars($event['category']) ?></span>
        <h1><?= htmlspecialchars($event['title']) ?></h1>
        
        <div class="event-meta" style="font-size: 1.1rem; color: #4B5563; margin-bottom: 2rem;">
            <strong>Thời gian:</strong> <?= date('d/m/Y H:i', strtotime($event['event_date'])) ?> <br>
            <strong>Địa điểm:</strong> <?= htmlspecialchars($event['location']) ?> <br>
            <strong>Tình trạng vé:</strong> <span style="color: var(--danger); font-weight: 800;"><?= count($booked_seats ?? []) ?></span> đã đặt / <span style="color: #10B981; font-weight: 800;"><?= $available_seats ?? 0 ?></span> còn trống
        </div>

        <h3>Giới thiệu sự kiện</h3>
        <div class="event-description">
            <?= nl2br(htmlspecialchars($event['description'])) ?>
        </div>

    </div>

    <div class="event-sidebar">
        <?php $isPast = strtotime($event['event_date']) <= time(); ?>
        
        <?php if($isPast): ?>
            <h3>Đã kết thúc</h3>
            <div class="alert alert-error mt-4" style="text-align: center; margin-bottom: 2rem;">Sự kiện này đã kết thúc vào <?= date('d/m/Y', strtotime($event['event_date'])) ?></div>
            
            <div class="comments-section" style="margin-top: 2rem;">
                <h3 style="font-size: 1.2rem; margin-bottom: 1.5rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Bình luận (<?= count($comments) ?>)</h3>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="" style="margin-bottom: 2rem; background: var(--card-bg); padding: 1rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <input type="hidden" name="action" value="comment">
                        <textarea name="content" rows="3" placeholder="Chia sẻ cảm nghĩ của bạn về sự kiện này..." style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; resize: vertical; margin-bottom: 10px;" required></textarea>
                        <button type="submit" class="btn btn-primary" style="padding: 8px 20px;">Gửi bình luận</button>
                    </form>
                <?php else: ?>
                    <div style="margin-bottom: 2rem; padding: 1rem; background: #f3f4f6; border-radius: 8px; text-align: center;">
                        <p style="margin: 0; color: #4B5563;">Vui lòng <a href="index.php?controller=auth&action=login" style="color: var(--primary-color); font-weight: bold;">đăng nhập</a> để bình luận.</p>
                    </div>
                <?php endif; ?>

                <div class="comments-list" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php if(empty($comments)): ?>
                        <p style="color: var(--text-muted); font-style: italic;">Chưa có bình luận nào. Hãy là người đầu tiên!</p>
                    <?php else: ?>
                        <?php foreach($comments as $c): ?>
                            <div class="comment-item" style="display: flex; gap: 15px;">
                                <div class="comment-avatar" style="flex-shrink: 0;">
                                    <div style="width: 45px; height: 45px; background: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem;">
                                        <?= strtoupper(substr($c['full_name'], 0, 1)) ?>
                                    </div>
                                </div>
                                <div class="comment-content" style="flex-grow: 1; background: #f9fafb; padding: 12px 15px; border-radius: 0 12px 12px 12px;">
                                    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 5px;">
                                        <strong style="color: #111;"><?= htmlspecialchars($c['full_name']) ?></strong>
                                        <span style="font-size: 0.8rem; color: #6b7280;"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                                    </div>
                                    <div style="color: #374151; line-height: 1.5; font-size: 0.95rem;">
                                        <?= nl2br(htmlspecialchars($c['content'])) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <h3>Đăng ký Tham gia</h3>
            <div class="capacity-info" style="display: flex; justify-content: space-between; background: #f3f4f6; padding: 12px; border-radius: 8px; margin-bottom: 1.5rem;">
                <span style="font-size: 0.95rem;">Tổng sức chứa: <b><?= $event['capacity'] ?></b></span>
                <span style="font-size: 0.95rem; color: <?= ($available_seats ?? 0) > 0 ? '#10B981' : '#EF4444' ?>;">Còn trống: <b style="font-size: 1.1rem;"><?= $available_seats ?? 0 ?></b> ghế</span>
            </div>
            <div class="countdown-timer alert alert-success" data-date="<?= $event['event_date'] ?>" style="font-weight: bold; text-align: center; margin-bottom: 1.5rem;">Đang tính thời gian...</div>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if(!empty($success)): ?>
                <!-- Render Success Modal -->
                <div id="success-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 10000; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center;">
                    <div style="background: #fff; width: 100%; max-width: 450px; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); animation: popIn 0.3s ease-out;">
                        <div style="width: 60px; height: 60px; background: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                            <svg width="30" height="30" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 style="margin: 0 0 10px 0; color: #111; font-size: 1.5rem;">Cảm ơn bạn!</h3>
                        <p style="color: #4B5563; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem;"><?= htmlspecialchars($success) ?></p>
                        <button onclick="document.getElementById('success-modal').style.display='none'" style="background: #d81b60; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: background 0.2s; width: 100%;">Đóng và tiếp tục mua vé</button>
                    </div>
                </div>
                <style>@keyframes popIn { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }</style>
            <?php endif; ?>

            <form method="POST" action="" id="checkout-form" style="display: none;">
                    <input type="number" id="quantity" name="quantity" value="0">
                    <input type="hidden" name="selected_seats" id="selected_seats_input">
                </form>

                <div style="background: #f3f4f6; padding: 20px; border-radius: 8px; text-align: center;">
                    <h4 style="margin-top: 0; font-size: 1.2rem; color: #111;">Sẵn sàng tham gia sự kiện?</h4>
                    <p style="color: #666; margin-bottom: 20px;">Vui lòng chọn ghế ngồi của bạn trên sơ đồ rạp.</p>
                    <button type="button" onclick="openSeatModal()" style="width: 100%; padding: 15px; font-size: 1.1rem; background: #d81b60; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: background 0.2s;">ĐẶT VÉ NGAY</button>
                </div>

                <!-- Seat Modal -->
                <div id="seat-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999; background: rgba(0,0,0,0.8); align-items: center; justify-content: center;">
                    <div style="background: #fff; width: 100%; max-width: 800px; max-height: 90vh; display: flex; flex-direction: column; border-radius: 8px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                        
                        <!-- Header -->
                        <div style="background: #d81b60; color: #fff; padding: 15px 20px; display: flex; align-items: center; position: relative;">
                            <button type="button" onclick="closeSeatModal()" style="background: none; border: none; color: #fff; font-size: 1.8rem; cursor: pointer; padding: 0; line-height: 1; margin-right: 20px;">&lsaquo;</button>
                            <h3 style="margin: 0; flex-grow: 1; text-align: center; font-size: 1.2rem;">Mua vé sự kiện</h3>
                            <div style="width: 20px;"></div> <!-- spacer -->
                        </div>

                        <!-- Seat Area -->
                        <div style="background: #2a2a2a; padding: 30px 20px; flex-grow: 1; overflow-y: auto; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 250px; height: 3px; background: #fff; margin-bottom: 8px;"></div>
                            <div style="color: #fff; font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 30px;">MÀN HÌNH</div>

                            <div id="modal-seat-grid" style="display: flex; flex-direction: column; gap: 8px; align-items: center;">
                                <!-- Rows of seats generated by JS -->
                            </div>

                            <!-- Legend -->
                            <div style="display: flex; gap: 20px; margin-top: 40px; font-size: 0.85rem; color: #fff; flex-wrap: wrap; justify-content: center;">
                                <span style="display: flex; align-items: center; gap: 8px;"><div style="width:20px;height:20px;background:#424242;border-radius:4px;"></div> Đã đặt</span>
                                <span style="display: flex; align-items: center; gap: 8px;"><div style="width:20px;height:20px;background:#d81b60;border-radius:4px;"></div> Bạn chọn</span>
                                <span style="display: flex; align-items: center; gap: 8px;"><div style="width:20px;height:20px;background:#e67e22;border-radius:4px;"></div> VIP (Cao cấp)</span>
                                <span style="display: flex; align-items: center; gap: 8px;"><div style="width:20px;height:20px;background:#673ab7;border-radius:4px;"></div> Thường</span>
                                <span style="display: flex; align-items: center; gap: 8px;"><div style="width:20px;height:20px;background:#3498db;border-radius:4px;"></div> Cuối (Tiết kiệm)</span>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div style="background: #fff; padding: 20px;">
                            <div style="display: flex; gap: 15px; align-items: flex-start; margin-bottom: 15px;">
                                <div style="background: #f1c40f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.9rem; font-weight: bold;">SK</div>
                                <div>
                                    <h4 style="margin: 0 0 5px 0; font-size: 1.2rem; color: #111;"><?= htmlspecialchars($event['title']) ?></h4>
                                    <p style="margin: 0; font-size: 0.9rem; color: #d81b60;"><?= date('H:i', strtotime($event['event_date'])) ?> ~ Hôm nay · <?= htmlspecialchars($event['location']) ?></p>
                                </div>
                            </div>

                            <div style="border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 12px 0; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #666;">Chỗ ngồi</span>
                                <span id="modal-selected-seats-text" style="font-weight: bold; color: #111; text-align: right; max-width: 60%;">...</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="color: #666; font-size: 0.9rem;">Tạm tính</div>
                                    <div id="modal-total-price" style="font-size: 1.5rem; font-weight: bold; color: #111;">0đ</div>
                                </div>
                                <button type="button" onclick="submitBooking()" style="background: #d81b60; color: #fff; border: none; padding: 12px 40px; border-radius: 8px; font-weight: bold; font-size: 1.1rem; cursor: pointer; transition: background 0.2s;">Mua vé</button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    const priceVip = <?= $event['price_vip'] ?>;
                    const priceNormal = <?= $event['price_normal'] ?>;
                    const priceEconomy = <?= $event['price_economy'] ?>;
                    const capacity = <?= $event['capacity'] ?>;
                    const bookedSeats = <?= json_encode($booked_seats ?? []) ?>;
                    
                    const modalSeatGrid = document.getElementById('modal-seat-grid');
                    const qtyInput = document.getElementById('quantity');
                    const selectedSeatsInput = document.getElementById('selected_seats_input');
                    const modalSelectedSeatsText = document.getElementById('modal-selected-seats-text');
                    const modalTotalPrice = document.getElementById('modal-total-price');
                    
                    let selectedSeats = [];

                    const cols = 10;
                    const rows = Math.ceil(capacity / cols);
                    const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

                    function renderSeats() {
                        modalSeatGrid.innerHTML = '';

                        for (let r = 0; r < rows; r++) {
                            const rowDiv = document.createElement('div');
                            rowDiv.style.display = 'flex';
                            rowDiv.style.gap = '8px';
                            rowDiv.style.justifyContent = 'center';

                            const rowLetter = alphabet[r % 26];
                            
                            let defaultColor = '#673ab7'; // Normal
                            if (r < Math.ceil(rows * 0.3)) {
                                defaultColor = '#e67e22'; // VIP
                            } else if (r >= Math.floor(rows * 0.7)) {
                                defaultColor = '#3498db'; // Economy
                            }

                            for (let c = 1; c <= cols; c++) {
                                const seatIndex = r * cols + c;
                                if (seatIndex > capacity) break; // limit to capacity

                                const seatLabel = rowLetter + c;
                                
                                const btn = document.createElement('div');
                                btn.innerText = seatLabel;
                                btn.style.width = '38px';
                                btn.style.height = '38px';
                                btn.style.display = 'flex';
                                btn.style.alignItems = 'center';
                                btn.style.justifyContent = 'center';
                                btn.style.borderRadius = '6px';
                                btn.style.cursor = 'pointer';
                                btn.style.fontSize = '0.8rem';
                                btn.style.userSelect = 'none';
                                btn.style.color = '#fff';
                                btn.style.fontWeight = 'bold';
                                btn.style.transition = 'transform 0.1s';
                                
                                // Backward compatibility check (seatIndex or seatLabel)
                                if (bookedSeats.includes(seatLabel) || bookedSeats.includes(seatIndex.toString())) {
                                    btn.style.backgroundColor = '#424242';
                                    btn.style.cursor = 'not-allowed';
                                    btn.style.opacity = '0.7';
                                } else {
                                    btn.style.backgroundColor = defaultColor;
                                    
                                    btn.addEventListener('click', () => {
                                        const idx = selectedSeats.indexOf(seatLabel);
                                        if (idx > -1) {
                                            selectedSeats.splice(idx, 1);
                                            btn.style.backgroundColor = defaultColor;
                                            btn.style.transform = 'scale(1)';
                                        } else {
                                            const maxAllowed = Math.min(10, <?= $available_seats ?? 0 ?>);
                                            if (selectedSeats.length < maxAllowed) {
                                                selectedSeats.push(seatLabel);
                                                btn.style.backgroundColor = '#d81b60'; // Pink
                                                btn.style.transform = 'scale(1.1)';
                                            } else {
                                                alert(`Hệ thống chỉ cho phép mua tối đa ${maxAllowed} vé mỗi lần!`);
                                            }
                                        }
                                        updateModalUI();
                                    });
                                }
                                
                                // Initial selected state
                                if (selectedSeats.includes(seatLabel)) {
                                    btn.style.backgroundColor = '#d81b60';
                                    btn.style.transform = 'scale(1.1)';
                                }
                                
                                rowDiv.appendChild(btn);
                            }
                            modalSeatGrid.appendChild(rowDiv);
                        }
                    }

                    function updateModalUI() {
                        selectedSeatsInput.value = selectedSeats.join(',');
                        qtyInput.value = selectedSeats.length || 0;
                        
                        modalSelectedSeatsText.innerText = selectedSeats.length > 0 ? selectedSeats.join(', ') : '...';
                        
                        let total = 0;
                        selectedSeats.forEach(seat => {
                            const r = alphabet.indexOf(seat[0]);
                            if (r < Math.ceil(rows * 0.3)) {
                                total += priceVip;
                            } else if (r >= Math.floor(rows * 0.7)) {
                                total += priceEconomy;
                            } else {
                                total += priceNormal;
                            }
                        });
                        
                        modalTotalPrice.innerText = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
                    }

                    function openSeatModal() {
                        renderSeats();
                        updateModalUI();
                        document.getElementById('seat-modal').style.display = 'flex';
                        document.body.style.overflow = 'hidden'; // prevent background scroll
                    }

                    function closeSeatModal() {
                        document.getElementById('seat-modal').style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }

                    function submitBooking() {
                        if (selectedSeats.length === 0) {
                            alert("Vui lòng chọn ít nhất 1 chỗ ngồi trên sơ đồ!");
                            return;
                        }
                        document.getElementById('checkout-form').submit();
                    }
                </script>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
