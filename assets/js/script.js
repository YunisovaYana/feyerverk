// Мобильное меню
// const mobileMenuBtn = document.getElementById('mobileMenuBtn');
// const mainNav = document.querySelector('.main-nav');

// if (mobileMenuBtn && mainNav) {
//     mobileMenuBtn.addEventListener('click', () => {
//         mainNav.classList.toggle('active');
//     });
//     window.addEventListener('resize', () => {
//         if (window.innerWidth > 768) mainNav.classList.remove('active');
//     });
// }

document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');

    if (mobileMenuBtn && mainNav) {
        mobileMenuBtn.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
    }
});


// Табы в профиле
const tabBtns = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const tabId = btn.getAttribute('data-tab');
        tabBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        tabContents.forEach(content => {
            content.classList.remove('active');
            if (content.id === tabId) content.classList.add('active');
        });
    });
});

// Минимальная дата
const dateInputs = document.querySelectorAll('input[type="date"]');
const today = new Date().toISOString().split('T')[0];
dateInputs.forEach(input => {
    if (!input.min) input.setAttribute('min', today);
});

// Плавное появление
document.querySelectorAll('.service-card, .booking-card, .review-mosaic-card').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(15px)';
    setTimeout(() => {
        el.style.transition = 'opacity 0.4s, transform 0.4s';
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
    }, i * 50);
});

// Маска телефона
document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function(e) {
        let value = this.value.replace(/\D/g, '');

        if (value.length === 0) {
            this.value = '';
            return;
        }

        if (value[0] === '8') value = '7' + value.slice(1);
        if (value[0] !== '7') value = '7' + value;

        if (value.length > 11) value = value.slice(0, 11);

        let formatted = '+7';
        if (value.length > 1) formatted += ' (' + value.slice(1, 4);
        if (value.length >= 4) formatted += ') ' + value.slice(4, 7);
        if (value.length >= 7) formatted += '-' + value.slice(7, 9);
        if (value.length >= 9) formatted += '-' + value.slice(9, 11);

        this.value = formatted;
    });
});


// Слайдер
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('reviewsSlider');
    if (!slider) return;

    const slides = slider.querySelectorAll('.review-slide');
    let currentIndex = 0;
    const totalSlides = slides.length;

    function getVisibleCount() {
        if (window.innerWidth < 768) return 1;
        if (window.innerWidth < 992) return 2;
        return 3;
    }

    function updateSlider() {
        const visibleCount = getVisibleCount();
        const maxIndex = totalSlides - visibleCount;
        if (currentIndex > maxIndex) currentIndex = maxIndex;
        if (currentIndex < 0) currentIndex = 0;

        const slideWidth = slides[0].offsetWidth + 30;
        slider.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
    }

    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');

    if(nextBtn) {
        nextBtn.addEventListener('click', () => {
            if (currentIndex < totalSlides - getVisibleCount()) {
                currentIndex++;
                updateSlider();
            }
        });
    }

    if(prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });
    }

    window.addEventListener('resize', updateSlider);
    updateSlider();
});

// Мобильное меню для админки
document.addEventListener('DOMContentLoaded', function() {
    const adminBurgerBtn = document.getElementById('adminBurgerBtn');
    const adminNav = document.getElementById('adminNav');

    if (adminBurgerBtn && adminNav) {
        adminBurgerBtn.addEventListener('click', function() {
            adminNav.classList.toggle('active');
        });
    }
});

// Расчет стоимости при бронировании
document.addEventListener('DOMContentLoaded', function() {
    const guestsInput = document.getElementById('guestsCount');

    if (guestsInput) {
        function updateTotalPrice() {
            const guests = parseInt(guestsInput.value) || 1;

            const basePrice = parseInt(document.getElementById('totalPriceHidden').defaultValue);

            const extraCharge = Math.floor((guests - 1) / 10) * 1000;
            const total = basePrice + extraCharge;

            document.getElementById('extraChargeDisplay').textContent = extraCharge.toLocaleString('ru-RU') + ' ₽';
            document.getElementById('finalPriceDisplay').textContent = total.toLocaleString('ru-RU') + ' ₽';
            document.getElementById('totalPriceHidden').value = total;
        }

        guestsInput.addEventListener('input', updateTotalPrice);
        updateTotalPrice();
    }
});