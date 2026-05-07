// assets/js/main.js
document.addEventListener('DOMContentLoaded', () => {
    // Countdown Timer Logic
    const timers = document.querySelectorAll('.countdown-timer');
    
    if (timers.length > 0) {
        setInterval(() => {
            const now = new Date().getTime();
            
            timers.forEach(timer => {
                const eventDateStr = timer.getAttribute('data-date');
                const eventDate = new Date(eventDateStr.replace(/-/g, '/')).getTime();
                const distance = eventDate - now;
                
                if (distance < 0) {
                    timer.innerHTML = "Sự kiện đang diễn ra hoặc đã kết thúc";
                    timer.style.color = "var(--text-muted)";
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                timer.innerHTML = `⏳ Còn lại: ${days} ngày ${hours} giờ ${minutes} phút ${seconds} giây`;
            });
        }, 1000);
    }
});
