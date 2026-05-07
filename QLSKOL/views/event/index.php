<?php require_once 'views/layout/header.php'; ?>

<!-- Top Banner Slider (3D Coverflow) -->
<div class="swiper bannerSwiper" style="width: 100%; max-width: 100%; margin: 1rem auto 3rem; padding: 1rem 0; overflow: hidden;">
  <div class="swiper-wrapper">
    <?php if(!empty($banners)): ?>
      <?php foreach($banners as $banner): ?>
        <?php $imgSrc = strpos($banner['image_url'], 'http') === 0 ? $banner['image_url'] : 'assets/uploads/' . $banner['image_url']; ?>
        <div class="swiper-slide" style="background-position: center; background-size: cover; width: 800px; max-width: 90vw; height: 350px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.15);">
          <?php if($banner['event_id']): ?>
            <a href="index.php?controller=event&action=detail&id=<?= $banner['event_id'] ?>" style="display: block; width: 100%; height: 100%;">
              <img src="<?= htmlspecialchars($imgSrc) ?>" style="display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" alt="Banner" />
            </a>
          <?php else: ?>
            <img src="<?= htmlspecialchars($imgSrc) ?>" style="display: block; width: 100%; height: 100%; object-fit: cover;" alt="Banner" />
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
        <div class="swiper-slide" style="background-position: center; background-size: cover; width: 800px; max-width: 90vw; height: 350px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.15);">
          <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" style="display: block; width: 100%; height: 100%; object-fit: cover;" alt="Default Banner" />
        </div>
    <?php endif; ?>
  </div>
  <div class="swiper-pagination"></div>
</div>

<style>
.bannerSwiper .swiper-slide {
  opacity: 0.5;
  transition: opacity 0.3s;
}
.bannerSwiper .swiper-slide-active {
  opacity: 1;
}
.bannerSwiper .swiper-pagination-bullet-active {
    background: var(--primary-color);
}
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
      if (typeof Swiper !== 'undefined') {
          var swiper = new Swiper(".bannerSwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            coverflowEffect: {
              rotate: 0,
              stretch: 60,
              depth: 300,
              modifier: 1,
              slideShadows: true,
            },
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
              el: ".swiper-pagination",
              clickable: true
            },
          });

          var upcomingSwiper = new Swiper(".upcomingSwiper", {
              slidesPerView: "auto",
              spaceBetween: 20,
              freeMode: true,
              grabCursor: true,
          });

          var pastSwiper = new Swiper(".pastSwiper", {
              slidesPerView: "auto",
              spaceBetween: 20,
              freeMode: true,
              grabCursor: true,
          });
      }
  });
</script>

<h2 style="text-align: center; margin-bottom: 1.5rem; font-size: 2rem;">Khám phá Sự kiện</h2>
<div class="events-category-filters" style="display: flex; gap: 10px; margin-bottom: 2rem; justify-content: center; flex-wrap: wrap;">
    <a href="index.php" class="btn <?= empty($category) ? '' : 'btn-outline' ?>" style="width: auto; padding: 0.5rem 1.5rem;">Tất cả</a>
    <a href="index.php?category=IT" class="btn <?= $category === 'IT' ? '' : 'btn-outline' ?>" style="width: auto; padding: 0.5rem 1.5rem;">IT & Công nghệ</a>
    <a href="index.php?category=Music" class="btn <?= $category === 'Music' ? '' : 'btn-outline' ?>" style="width: auto; padding: 0.5rem 1.5rem;">Âm nhạc</a>
    <a href="index.php?category=Workshop" class="btn <?= $category === 'Workshop' ? '' : 'btn-outline' ?>" style="width: auto; padding: 0.5rem 1.5rem;">Hội thảo</a>
</div><div class="events-section" style="position: relative; overflow: hidden; margin-left: -20px; margin-right: -20px; padding: 0 20px;">
    <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Sự kiện sắp diễn ra</h3>
    <div class="swiper upcomingSwiper" style="padding-bottom: 20px;">
        <div class="swiper-wrapper">
            <?php if (empty($upcomingEvents)): ?>
                <div class="swiper-slide" style="width: auto;"><p>Không có sự kiện nào sắp diễn ra.</p></div>
            <?php else: ?>
                <?php foreach($upcomingEvents as $event): ?>
                    <div class="swiper-slide event-card" style="width: 350px; max-width: 85vw; height: auto; display: flex; flex-direction: column; position: relative;">
                        <?php if($event['capacity'] > 0 && ($event['booked_count'] / $event['capacity']) > 0.5): ?>
                            <div style="position: absolute; top: 15px; right: 15px; background: linear-gradient(45deg, #ef4444, #f97316); color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; z-index: 10; display: flex; align-items: center; gap: 4px; box-shadow: 0 4px 6px rgba(239,68,68,0.3);">
                                🔥 HOT
                            </div>
                        <?php endif; ?>
                        <?php $banner_src = strpos($event['banner_image'], 'http') === 0 ? $event['banner_image'] : 'assets/uploads/' . $event['banner_image']; ?>
                        <img src="<?= htmlspecialchars($banner_src) ?>" alt="<?= htmlspecialchars($event['title']) ?>" class="event-image" onerror="this.src='https://via.placeholder.com/400x200?text=No+Image'" style="height: 200px; object-fit: cover; border-radius: var(--border-radius) var(--border-radius) 0 0;">
                        <div class="event-content" style="flex-grow: 1; display: flex; flex-direction: column; padding: 20px;">
                            <div class="event-category" style="margin-bottom: 10px;"><?= htmlspecialchars($event['category']) ?></div>
                            <h3 class="event-title" style="margin-bottom: 15px; line-height: 1.4;"><?= htmlspecialchars($event['title']) ?></h3>
                            
                            <div class="event-meta" style="flex-grow: 1; display: flex; flex-direction: column; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 8px; color: #4B5563;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span style="font-size: 0.95rem; font-weight: 500;"><?= date('d/m/Y', strtotime($event['event_date'])) ?></span>
                                    <span style="color: #D1D5DB;">|</span>
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span style="font-size: 0.95rem; font-weight: 500;"><?= date('H:i', strtotime($event['event_date'])) ?></span>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 8px; color: #4B5563;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span style="font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($event['location']) ?>"><?= htmlspecialchars($event['location']) ?></span>
                                </div>

                                <div style="margin-top: 5px; padding-top: 15px; border-top: 1px dashed #E5E7EB; display: flex; align-items: center; justify-content: space-between;">
                                    <div style="font-size: 1rem; color: var(--primary-color); font-weight: bold; display: flex; align-items: center; gap: 6px;">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                                        Đã đặt: <?= $event['booked_count'] ?>/<?= $event['capacity'] ?>
                                    </div>
                                    <?php 
                                        $percent = $event['capacity'] > 0 ? min(100, round(($event['booked_count'] / $event['capacity']) * 100)) : 0; 
                                        $color = $percent >= 80 ? '#ef4444' : ($percent >= 50 ? '#f59e0b' : '#10b981');
                                    ?>
                                    <div style="font-size: 0.85rem; font-weight: bold; color: <?= $color ?>; background: <?= $color ?>20; padding: 2px 8px; border-radius: 12px;">
                                        <?= $percent ?>%
                                    </div>
                                </div>
                            </div>
                            
                            <div class="countdown-timer mb-4 mt-4" data-date="<?= $event['event_date'] ?>" style="font-weight: bold; color: var(--danger); font-size: 0.95rem; text-align: center; background: #fef2f2; padding: 8px; border-radius: 8px;">Đang tính thời gian...</div>
                            <div class="event-footer" style="margin-top: auto;">
                                <a href="index.php?controller=event&action=detail&id=<?= $event['id'] ?>" class="btn btn-outline" style="width: 100%;">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="events-section" style="margin-top: 4rem; position: relative; overflow: hidden; margin-left: -20px; margin-right: -20px; padding: 0 20px;">
    <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem; color: var(--text-muted);">Sự kiện đã kết thúc</h3>
    <div class="swiper pastSwiper" style="opacity: 0.8; padding-bottom: 20px;">
        <div class="swiper-wrapper">
            <?php if (empty($pastEvents)): ?>
                <div class="swiper-slide" style="width: auto;"><p>Chưa có sự kiện nào kết thúc.</p></div>
            <?php else: ?>
                <?php foreach($pastEvents as $event): ?>
                    <div class="swiper-slide event-card" style="width: 350px; max-width: 85vw; height: auto; display: flex; flex-direction: column; position: relative;">
                        <?php if($event['booked_count'] >= 3 || ($event['capacity'] > 0 && $event['booked_count'] / $event['capacity'] >= 0.3)): ?>
                            <div style="position: absolute; top: 15px; right: 15px; background: linear-gradient(45deg, #ef4444, #f97316); color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; z-index: 10; display: flex; align-items: center; gap: 4px; box-shadow: 0 4px 6px rgba(239,68,68,0.3);">
                                🔥 HOT
                            </div>
                        <?php endif; ?>
                        <?php $banner_src = strpos($event['banner_image'], 'http') === 0 ? $event['banner_image'] : 'assets/uploads/' . $event['banner_image']; ?>
                        <img src="<?= htmlspecialchars($banner_src) ?>" alt="<?= htmlspecialchars($event['title']) ?>" class="event-image" onerror="this.src='https://via.placeholder.com/400x200?text=No+Image'" style="filter: grayscale(100%); height: 200px; object-fit: cover; border-radius: var(--border-radius) var(--border-radius) 0 0;">
                        <div class="event-content" style="flex-grow: 1; display: flex; flex-direction: column; padding: 20px;">
                            <div class="event-category" style="margin-bottom: 10px; background: #6B7280; color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: bold; display: inline-block; align-self: flex-start;"><?= htmlspecialchars($event['category']) ?></div>
                            <h3 class="event-title" style="margin-bottom: 15px; line-height: 1.4; color: #4B5563;"><?= htmlspecialchars($event['title']) ?></h3>
                            
                            <div class="event-meta" style="flex-grow: 1; display: flex; flex-direction: column; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 8px; color: #6B7280;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span style="font-size: 0.95rem; font-weight: 500;"><?= date('d/m/Y', strtotime($event['event_date'])) ?></span>
                                    <span style="color: #D1D5DB;">|</span>
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span style="font-size: 0.95rem; font-weight: 500;"><?= date('H:i', strtotime($event['event_date'])) ?></span>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 8px; color: #6B7280;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span style="font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($event['location']) ?>"><?= htmlspecialchars($event['location']) ?></span>
                                </div>

                                <div style="margin-top: 5px; padding-top: 15px; border-top: 1px dashed #E5E7EB; display: flex; align-items: center; justify-content: space-between; filter: grayscale(100%); opacity: 0.7;">
                                    <div style="font-size: 1rem; color: var(--primary-color); font-weight: bold; display: flex; align-items: center; gap: 6px;">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                                        Đã đặt: <?= $event['booked_count'] ?>/<?= $event['capacity'] ?>
                                    </div>
                                    <?php 
                                        $percent = $event['capacity'] > 0 ? min(100, round(($event['booked_count'] / $event['capacity']) * 100)) : 0; 
                                    ?>
                                    <div style="font-size: 0.85rem; font-weight: bold; color: #10b981; background: #10b98120; padding: 2px 8px; border-radius: 12px;">
                                        <?= $percent ?>%
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4 mt-4" style="text-align: center;"><span class="badge" style="background: #E5E7EB; color: #6B7280; width: 100%; display: inline-block; padding: 8px;">Đã kết thúc</span></div>
                            <div class="event-footer" style="margin-top: auto;">
                                <a href="index.php?controller=event&action=detail&id=<?= $event['id'] ?>" class="btn btn-secondary" style="width: 100%;">Xem lại</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="feedback-section" style="margin-top: 5rem; margin-bottom: 2rem;">
    <h3 style="text-align: center; margin-bottom: 2rem; font-size: 1.8rem; text-transform: uppercase;">Khách hàng thân thiết gần đây</h3>
    <div class="events-grid" style="grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));">
        
        <?php
        $feedbacks = [
            [
                'name' => 'Nguyenhuuda***',
                'time' => 'Vài giây trước',
                'event' => 'VIP: Sự kiện Đặc Biệt',
                'price' => '500,000 đ',
                'comment' => 'Tôi năm nay hơn 70 tuổi rồi mà chưa gặp cái web nào mua vé duyệt nhanh như thế này cả... Phải tôi thì tôi vote luôn 10 sao cho admin!',
                'avatar' => 'assets/images/bac_da.jpg'
            ],
            [
                'name' => 'ad***',
                'time' => '10 phút trước',
                'event' => 'Hội thảo AI & Tương lai',
                'price' => '150,000 đ',
                'comment' => 'Trước toàn mua vé qua trung gian bị scam tức lộn ruột. Nay tìm được web của admin làm ăn có tâm, hỗ trợ nhanh gọn lẹ. Rate 5 sao!',
                'avatar' => 'https://i.pravatar.cc/150?img=11'
            ],
            [
                'name' => 'ph***',
                'time' => '34 phút trước',
                'event' => 'Đêm nhạc Indie',
                'price' => '200,000 đ',
                'comment' => 'Lần đầu mua ở web mà bất ngờ thật sự, nạp tiền 1s lên điểm, chốt đơn phát vé gửi về mail luôn. Không cần chờ đợi mòn mỏi.',
                'avatar' => 'https://i.pravatar.cc/150?img=32'
            ]
        ];
        ?>
        
        <?php foreach($feedbacks as $fb): ?>
            <div style="background: var(--card-bg); border-radius: var(--border-radius); padding: 1.5rem; box-shadow: var(--shadow-sm); transition: var(--transition);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="<?= $fb['avatar'] ?>" alt="avatar" style="width: 40px; height: 40px; border-radius: 50%;">
                        <div>
                            <div style="font-weight: bold; display: flex; align-items: center; gap: 5px;">
                                <?= $fb['name'] ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="#3B82F6"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">🕒 <?= $fb['time'] ?></div>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: #06B6D4; font-size: 0.8rem; font-weight: bold; margin-bottom: 3px;">✅ Đã thanh toán</div>
                        <div style="color: var(--danger); font-weight: bold;"><?= $fb['price'] ?></div>
                    </div>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <span style="font-size: 0.9rem; color: var(--text-muted);">Sự kiện: </span>
                    <strong style="color: var(--primary-color); font-size: 0.95rem;"><?= $fb['event'] ?></strong>
                </div>

                <div style="background: #F9FAFB; border-left: 4px solid var(--primary-color); padding: 1rem; border-radius: 12px;">
                    <div style="color: #F59E0B; margin-bottom: 0.5rem; font-size: 1.2rem; letter-spacing: 2px;">★★★★★</div>
                    <p style="font-style: italic; font-size: 0.95rem; color: #4B5563; margin: 0; line-height: 1.5;">"<?= $fb['comment'] ?>"</p>
                </div>
            </div>
        <?php endforeach; ?>
        
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
