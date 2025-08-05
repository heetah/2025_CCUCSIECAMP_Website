document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
        max: 15,
        speed: 400,
        glare: true,
        "max-glare": 0.3,
        scale: 1.05
    });

    initScrollAnimations();
    initParallaxEffect();
    initDecorationLines();
    initCounters();
});

function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.animate-fade-up').forEach(el => {
        observer.observe(el);
    });
}

function initParallaxEffect() {
    const parallaxElements = document.querySelectorAll('.parallax-scroll');
    
    window.addEventListener('scroll', () => {
        requestAnimationFrame(() => {
            parallaxElements.forEach(element => {
                const speed = 0.5;
                const rect = element.getBoundingClientRect();
                const visible = rect.top < window.innerHeight && rect.bottom > 0;
                
                if (visible) {
                    const yPos = (window.pageYOffset - rect.top) * speed;
                    element.style.transform = `translateY(${yPos}px)`;
                }
            });
        });
    });
}

function initDecorationLines() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.width = '100%';
            }
        });
    });

    document.querySelectorAll('.decoration-line').forEach(line => {
        observer.observe(line);
    });
}

function initCounters() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const targetNumber = parseInt(target.textContent);
                animateCounter(target, targetNumber);
                observer.unobserve(target);
            }
        });
    });

    document.querySelectorAll('.counter').forEach(counter => {
        observer.observe(counter);
    });
}

function animateCounter(element, target) {
    let current = 0;
    const duration = 10000;
    const stepTime = 10;
    const steps = duration / stepTime;
    const increment = target / steps;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, stepTime);
}

let scrollTimeout;
window.addEventListener('scroll', () => {
    if (!scrollTimeout) {
        scrollTimeout = setTimeout(() => {
            scrollTimeout = null;
            requestAnimationFrame(() => {
                const scrolled = window.pageYOffset;
                const parallaxElements = document.querySelectorAll('.parallax-scroll');
                
                parallaxElements.forEach(element => {
                    const speed = 0.5;
                    const yPos = scrolled * speed;
                    element.style.transform = `translateY(${yPos}px)`;
                });
            });
        }, 16);
    }
});

document.addEventListener('mousemove', (e) => {
    requestAnimationFrame(() => {
        const parallaxItems = document.querySelectorAll('.enhanced-card');
        const mouseX = e.clientX;
        const mouseY = e.clientY;

        parallaxItems.forEach(item => {
            const rect = item.getBoundingClientRect();
            const itemX = rect.left + rect.width / 2;
            const itemY = rect.top + rect.height / 2;

            const diffX = mouseX - itemX;
            const diffY = mouseY - itemY;

            const maxRotate = 5;
            const rotateX = (diffY / window.innerHeight) * maxRotate;
            const rotateY = -(diffX / window.innerWidth) * maxRotate;

            item.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
    });
});

document.querySelectorAll('.enhanced-card').forEach(card => {
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
}); 