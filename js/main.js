// Main JavaScript
document.addEventListener('DOMContentLoaded', function () {
    // Mobile Navigation Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle) {
        navToggle.addEventListener('click', function () {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
        });
    }

    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Close mobile menu on link click
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function () {
            navMenu.classList.remove('active');
            navToggle.classList.remove('active');
        });
    });

    // Contact form handling
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังส่ง...';
            submitBtn.disabled = true;

            const formData = new FormData(contactForm);
            // Convert FormData to JSON object
            const data = {};
            formData.forEach((value, key) => data[key] = value);

            // Use absolute path to ensure we hit the correct file
            const apiPath = '/PortfolioWebsite/admin/contact_api.php';

            const sendRequest = () => {
                console.log('Sending message to:', apiPath);
                return fetch(apiPath + '?t=' + Date.now(), { // Cache buster
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok: ' + response.status + ' ' + response.statusText);
                        return response.text();
                    });
            };

            sendRequest()
                .then(text => {
                    try {
                        return JSON.parse(text); // Try to parse JSON
                    } catch (e) {
                        console.error('Server returned invalid JSON:', text);
                        throw new Error('Server error: Invalid JSON response');
                    }
                })
                .then(result => {
                    if (result.success) {
                        alert('ขอบคุณสำหรับข้อความ! เราจะติดต่อกลับเร็วๆ นี้');
                        contactForm.reset();
                    } else {
                        alert('เกิดข้อผิดพลาด: ' + (result.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('เกิดข้อผิดพลาดในการส่งข้อความ: ' + error.message);
                })
                .finally(() => {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                });
        });
    }

    // Animate elements on scroll
    const animateOnScroll = function () {
        const elements = document.querySelectorAll('.card, .section-header');
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            if (elementTop < windowHeight - 100) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    };

    // Initial animation setup
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run on load
});
