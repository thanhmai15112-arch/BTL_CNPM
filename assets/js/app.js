// app.js

// -----------------------------
// Carousel tự động chạy
// -----------------------------
const promoCarousel = document.querySelector('#promoCarousel');
if (promoCarousel) {
    const carousel = new bootstrap.Carousel(promoCarousel, {
        interval: 5000, // 5 giây đổi slide
        ride: 'carousel'
    });
}

// -----------------------------
// Hiệu ứng hover cho card
// -----------------------------
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.classList.add('shadow-lg');
        card.style.transform = 'scale(1.03)';
        card.style.transition = 'all 0.3s ease';
    });
    card.addEventListener('mouseleave', () => {
        card.classList.remove('shadow-lg');
        card.style.transform = 'scale(1)';
    });
});

// -----------------------------
// Hiệu ứng xuất hiện khi scroll
// -----------------------------
const revealElements = document.querySelectorAll('.card, h3');
function revealOnScroll() {
    const windowHeight = window.innerHeight;
    revealElements.forEach(el => {
        const elementTop = el.getBoundingClientRect().top;
        if (elementTop < windowHeight - 100) {
            el.classList.add('animate__animated', 'animate__fadeInUp');
        }
    });
}
window.addEventListener('scroll', revealOnScroll);

// -----------------------------
// Lazy load ảnh (tăng tốc độ tải)
// -----------------------------
document.addEventListener("DOMContentLoaded", () => {
    const lazyImages = document.querySelectorAll("img[data-src]");
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute("data-src");
                observer.unobserve(img);
            }
        });
    });
    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });
});

// -----------------------------
// Smooth scroll cho link nội bộ
// -----------------------------
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
