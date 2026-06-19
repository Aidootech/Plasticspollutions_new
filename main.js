/**
 * PlasticPollutions - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initCookieBanner();
    initSignupModal();
    initHeroSlider();
    initAnimatedCounters();
    initPetition();
    initPledges();
    initPlasticCarousel();
    initPasswordToggles();
    trackVisitor();
});

/* Navigation */
function initNavigation() {
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('nav-menu');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !expanded);
            menu.classList.toggle('active');
        });
    }

    document.querySelectorAll('.dropdown-toggle').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                btn.parentElement.classList.toggle('open');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown.open').forEach(d => d.classList.remove('open'));
        }
    });
}

/* Cookie Banner */
function initCookieBanner() {
    const banner = document.getElementById('cookie-banner');
    const acceptBtn = document.getElementById('cookie-accept');
    const learnBtn = document.getElementById('cookie-learn');

    if (!banner) return;

    if (!localStorage.getItem('cookies_accepted')) {
        banner.hidden = false;
    }

    acceptBtn?.addEventListener('click', () => {
        localStorage.setItem('cookies_accepted', 'true');
        banner.hidden = true;
    });

    learnBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        alert(
            'Cookie Policy:\n\n' +
            'We use essential cookies to:\n' +
            '• Remember your login session\n' +
            '• Track anonymous visitor statistics\n' +
            '• Store your cookie consent preference\n\n' +
            'We do not use third-party tracking cookies.'
        );
    });
}

/* Sign Up Modal */
function initSignupModal() {
    const modal = document.getElementById('signup-modal');
    const overlay = document.getElementById('signup-overlay');
    const closeBtn = document.getElementById('signup-close');
    const form = document.getElementById('signup-form');

    const openTriggers = [
        document.getElementById('open-signup-nav'),
        document.getElementById('open-signup-footer'),
        document.getElementById('open-signup-hero'),
        document.getElementById('open-signup-cta'),
    ].filter(Boolean);

    function openModal() {
        if (!modal) return;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        document.getElementById('signup-firstname')?.focus();
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
        document.body.style.overflow = '';
        clearSignupErrors();
    }

    openTriggers.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        openModal();
    }));

    closeBtn?.addEventListener('click', closeModal);
    overlay?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!validateSignupForm()) return;

        const submitBtn = document.getElementById('signup-submit');
        const feedback = document.getElementById('signup-feedback');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';

        const data = {
            first_name: document.getElementById('signup-firstname').value.trim(),
            last_name: document.getElementById('signup-lastname').value.trim(),
            email: document.getElementById('signup-email').value.trim(),
            password: document.getElementById('signup-password').value,
            confirm_password: document.getElementById('signup-confirm').value,
        };

        try {
            const response = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data),
            });
            const result = await response.json();

            showFeedback(feedback, result.message, result.success);

            if (result.success) {
                closeModal();
                showSignupSplash(result.redirect || 'dashboard.php', result.visitor_id);
            } else {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
            }
        } catch {
            showFeedback(feedback, 'Network error. Please try again.', false);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
        }
    });
}

function validateSignupForm() {
    let valid = true;
    clearSignupErrors();

    const firstName = document.getElementById('signup-firstname');
    const lastName = document.getElementById('signup-lastname');
    const email = document.getElementById('signup-email');
    const password = document.getElementById('signup-password');
    const confirm = document.getElementById('signup-confirm');

    if (!firstName.value.trim() || firstName.value.trim().length < 2) {
        setFieldError('error-firstname', 'First name must be at least 2 characters.');
        firstName.classList.add('error');
        valid = false;
    }

    if (!lastName.value.trim() || lastName.value.trim().length < 2) {
        setFieldError('error-lastname', 'Last name must be at least 2 characters.');
        lastName.classList.add('error');
        valid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value.trim())) {
        setFieldError('error-email', 'Please enter a valid email address.');
        email.classList.add('error');
        valid = false;
    }

    if (password.value.length < 8) {
        setFieldError('error-password', 'Password must be at least 8 characters.');
        password.classList.add('error');
        valid = false;
    } else if (!/[A-Z]/.test(password.value) || !/[0-9]/.test(password.value)) {
        setFieldError('error-password', 'Password must contain an uppercase letter and a number.');
        password.classList.add('error');
        valid = false;
    }

    if (password.value !== confirm.value) {
        setFieldError('error-confirm', 'Passwords do not match.');
        confirm.classList.add('error');
        valid = false;
    }

    return valid;
}

function clearSignupErrors() {
    document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
    document.querySelectorAll('#signup-form input').forEach(el => el.classList.remove('error'));
    const feedback = document.getElementById('signup-feedback');
    if (feedback) { feedback.className = 'form-feedback'; feedback.textContent = ''; }
}

function setFieldError(id, message) {
    const el = document.getElementById(id);
    if (el) el.textContent = message;
}

function showFeedback(el, message, success) {
    if (!el) return;
    el.textContent = message;
    el.className = 'form-feedback show ' + (success ? 'success' : 'error');
}

/* Sign-up splash screen with progress animation */
function showSignupSplash(redirectUrl, visitorId) {
    const splash = document.getElementById('signup-splash');
    const bar = document.getElementById('splash-progress-bar');
    const percent = document.getElementById('splash-percent');
    const status = document.getElementById('splash-status');
    if (!splash) {
        window.location.href = redirectUrl;
        return;
    }

    const steps = [
        { at: 15, text: 'Creating your account...' },
        { at: 40, text: 'Securing your credentials...' },
        { at: 65, text: visitorId ? 'Generating ID: ' + visitorId : 'Generating your visitor ID...' },
        { at: 85, text: 'Preparing your dashboard...' },
        { at: 100, text: 'Welcome aboard!' },
    ];

    splash.hidden = false;
    document.body.style.overflow = 'hidden';
    let progress = 0;

    const interval = setInterval(() => {
        progress = Math.min(progress + 2, 100);
        if (bar) bar.style.width = progress + '%';
        if (percent) percent.textContent = progress + '%';

        const step = [...steps].reverse().find(s => progress >= s.at);
        if (step && status) status.textContent = step.text;

        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(() => { window.location.href = redirectUrl; }, 600);
        }
    }, 50);
}

/* 3D Stacked Plastic Card Carousel */
function initPlasticCarousel() {
    const carousel = document.getElementById('plastic-carousel');
    if (!carousel) return;

    const cards = [...carousel.querySelectorAll('.plastic-card')];
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');
    const indicator = document.getElementById('carousel-indicator');
    const total = cards.length;
    let current = 0;
    let startX = 0;

    function updateCarousel() {
        cards.forEach((card, i) => {
            let offset = i - current;
            if (offset > total / 2) offset -= total;
            if (offset < -total / 2) offset += total;

            const absOffset = Math.abs(offset);
            const scale = 1 - absOffset * 0.08;
            const translateX = offset * 30;
            const translateZ = -absOffset * 80;
            const rotateY = offset * -12;
            const opacity = absOffset > 2 ? 0 : 1 - absOffset * 0.25;

            card.style.transform = `translateX(${translateX}px) translateZ(${translateZ}px) rotateY(${rotateY}deg) scale(${scale})`;
            card.style.opacity = opacity;
            card.style.zIndex = total - absOffset;
            card.style.pointerEvents = offset === 0 ? 'auto' : 'none';
        });

        if (indicator) indicator.textContent = `${current + 1} / ${total}`;
    }

    function goTo(index) {
        current = (index + total) % total;
        updateCarousel();
    }

    prevBtn?.addEventListener('click', () => goTo(current - 1));
    nextBtn?.addEventListener('click', () => goTo(current + 1));

    carousel.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    }, { passive: true });

    carousel.addEventListener('touchend', (e) => {
        const diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) goTo(diff > 0 ? current + 1 : current - 1);
    }, { passive: true });

    carousel.addEventListener('mousedown', (e) => { startX = e.clientX; });
    carousel.addEventListener('mouseup', (e) => {
        const diff = startX - e.clientX;
        if (Math.abs(diff) > 50) goTo(diff > 0 ? current + 1 : current - 1);
    });

    updateCarousel();
    setInterval(() => goTo(current + 1), 6000);
}

/* Hero Slider */
function initHeroSlider() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    if (!slides.length) return;

    let current = 0;
    const total = slides.length;

    function goTo(index) {
        slides[current].classList.remove('active');
        dots[current]?.classList.remove('active');
        current = (index + total) % total;
        slides[current].classList.add('active');
        dots[current]?.classList.add('active');
    }

    dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
    setInterval(() => goTo(current + 1), 5000);
}

/* Animated Counters */
function initAnimatedCounters() {
    const counters = document.querySelectorAll('[data-count]:not([data-visitor])');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

function animateCounter(el) {
    const target = parseFloat(el.dataset.count);
    const suffix = el.dataset.suffix || '';
    const prefix = el.dataset.prefix || '';
    const decimals = parseInt(el.dataset.decimals || '0');
    const duration = 2000;
    const start = performance.now();

    function update(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = (target * eased).toFixed(decimals);
        el.textContent = prefix + Number(value).toLocaleString() + suffix;

        if (progress < 1) requestAnimationFrame(update);
    }

    requestAnimationFrame(update);
}

/* Petition */
function initPetition() {
    const form = document.getElementById('petition-form');
    const counter = document.getElementById('petition-count');
    const feedback = document.getElementById('petition-feedback');
    const submitBtn = document.getElementById('sign-petition');

    if (!form) return;

    fetch('api/petition.php')
        .then(r => r.json())
        .then(data => {
            if (counter && data.count !== undefined) {
                counter.textContent = Number(data.count).toLocaleString();
            }
        })
        .catch(() => {});

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('petition-name').value.trim();
        const email = document.getElementById('petition-email').value.trim();

        if (!name || name.length < 2) {
            showFeedback(feedback, 'Please enter your full name.', false);
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFeedback(feedback, 'Please enter a valid email address.', false);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing...';

        const result = await submitForm('api/petition.php', { name, email }, feedback, (r) => {
            if (counter && r.count !== undefined) {
                counter.textContent = Number(r.count).toLocaleString();
            }
            form.reset();
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Signed — Thank You!';
            submitBtn.classList.remove('btn-accent');
            submitBtn.classList.add('btn-primary');
        });

        if (!result.success) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-pen"></i> Sign the Petition';
        }
    });
}

/* Pledge System */
function initPledges() {
    const pledgeForm = document.getElementById('pledge-form');
    const progressBar = document.getElementById('pledge-progress-bar');
    const pledgeCount = document.getElementById('pledge-total');
    const feedback = document.getElementById('pledge-feedback');
    const submitBtn = document.getElementById('pledge-submit-btn');

    if (!pledgeForm) return;

    function updatePledgeUI(count) {
        if (pledgeCount) pledgeCount.textContent = Number(count).toLocaleString();
        if (progressBar) progressBar.style.width = Math.min((count / 1000) * 100, 100) + '%';
    }

    fetch('api/pledge.php')
        .then(r => r.json())
        .then(data => { if (data.count !== undefined) updatePledgeUI(data.count); })
        .catch(() => updatePledgeUI(856));

    pledgeForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('pledge-name').value.trim();
        const email = document.getElementById('pledge-email').value.trim();
        const selected = pledgeForm.querySelector('input[name="pledge"]:checked');

        if (!name || name.length < 2) {
            showFeedback(feedback, 'Please enter your full name.', false);
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFeedback(feedback, 'Please enter a valid email address.', false);
            return;
        }
        if (!selected) {
            showFeedback(feedback, 'Please select a pledge option before submitting.', false);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        const result = await submitForm('api/pledge.php', {
            name, email, pledge: selected.value,
        }, feedback, (r) => {
            if (r.count !== undefined) updatePledgeUI(r.count);
            pledgeForm.reset();
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Pledge Submitted';
        });

        if (!result.success) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Submit My Pledge';
        }
    });
}

/* Password visibility toggle */
function initPasswordToggles() {
    document.querySelectorAll('.password-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            btn.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });
}

/* Upcoming campaigns slideshow */
function initUpcomingSlideshow() {
    const slideshow = document.getElementById('upcoming-slideshow');
    if (!slideshow) return;

    const slides = [...slideshow.querySelectorAll('.upcoming-slide')];
    const dots = [...slideshow.querySelectorAll('.upcoming-dot')];
    const prevBtn = document.getElementById('upcoming-prev');
    const nextBtn = document.getElementById('upcoming-next');
    let current = 0;
    const total = slides.length;

    function goTo(index) {
        current = (index + total) % total;
        slides.forEach((s, i) => s.classList.toggle('active', i === current));
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    prevBtn?.addEventListener('click', () => goTo(current - 1));
    nextBtn?.addEventListener('click', () => goTo(current + 1));
    dots.forEach(dot => dot.addEventListener('click', () => goTo(parseInt(dot.dataset.index))));

    setInterval(() => goTo(current + 1), 7000);
}

/* Visitor Counter */
async function trackVisitor() {
    const statEl = document.querySelector('[data-count][data-visitor]');
    const footerEl = document.getElementById('footer-visitors');

    function displayCount(count) {
        const formatted = Number(count).toLocaleString();
        if (footerEl) footerEl.textContent = formatted;
        if (statEl) {
            statEl.dataset.count = count;
            statEl.textContent = formatted;
        }
    }

    try {
        let response = await fetch('api/visitor.php');
        let data = await response.json();
        let count = data.count || 0;

        if (!sessionStorage.getItem('visited')) {
            sessionStorage.setItem('visited', 'true');
            response = await fetch('api/visitor.php', { method: 'POST' });
            data = await response.json();
            if (data.count) count = data.count;
            else count++;
        }

        displayCount(count);

        if (statEl) {
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    animateCounter(statEl);
                    observer.disconnect();
                }
            }, { threshold: 0.5 });
            observer.observe(statEl);
        }
    } catch {
        if (statEl && statEl.dataset.count) {
            displayCount(statEl.dataset.count);
        }
    }
}

/* Shared AJAX form handler */
async function submitForm(url, data, feedbackEl, onSuccess) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        const result = await response.json();
        showFeedback(feedbackEl, result.message, result.success);
        if (result.success && onSuccess) onSuccess(result);
        return result;
    } catch {
        showFeedback(feedbackEl, 'Network error. Please try again.', false);
        return { success: false };
    }
}

/* Login form handler (used on login.php) */
function initLoginForm() {
    const form = document.getElementById('login-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const feedback = document.getElementById('login-feedback');
        const lockout = document.getElementById('lockout-warning');
        const submitBtn = document.getElementById('login-submit');

        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;

        if (!email || !password) {
            showFeedback(feedback, 'Please fill in all fields.', false);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';

        const result = await submitForm('api/login.php', { email, password }, feedback, (r) => {
            setTimeout(() => {
                const params = new URLSearchParams(window.location.search);
                window.location.href = params.get('redirect') || r.redirect || 'dashboard.php';
            }, 1500);
        });

        if (result.locked && lockout) {
            lockout.classList.add('show');
            const mins = Math.ceil((result.remaining_seconds || 180) / 60);
            lockout.textContent = `Account locked. Try again in ${mins} minute(s).`;
        }

        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Login';
    });
}

/* Contact map — directions from user location */
function initContactMap() {
    const btn = document.getElementById('get-directions-btn');
    const status = document.getElementById('map-status');
    if (!btn) return;

    const destination = 'Pentecost+University,+Sowutuom,+Accra,+Ghana';
    const destCoords = '5.6101,-0.2813';

    btn.addEventListener('click', () => {
        if (status) status.textContent = 'Getting your location...';

        const openDirections = (origin) => {
            const url = origin
                ? `https://www.google.com/maps/dir/?api=1&origin=${origin}&destination=${destCoords}`
                : `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent('Pentecost University, Sowutuom, Accra, Ghana')}`;
            window.open(url, '_blank');
            if (status) status.textContent = 'Directions opened in Google Maps.';
        };

        if (!navigator.geolocation) {
            openDirections(null);
            if (status) status.textContent = 'Geolocation unavailable — showing route to Pentecost University.';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                openDirections(`${pos.coords.latitude},${pos.coords.longitude}`);
                if (status) status.textContent = 'Route from your location opened in Google Maps.';
            },
            () => {
                openDirections(null);
                if (status) status.textContent = 'Location access denied — showing route to Pentecost University instead.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
}

/* Contact form handler */
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const feedback = document.getElementById('contact-feedback');

        const data = {
            name: document.getElementById('contact-name').value.trim(),
            email: document.getElementById('contact-email').value.trim(),
            subject: document.getElementById('contact-subject').value.trim(),
            message: document.getElementById('contact-message').value.trim(),
        };

        if (!data.name || !data.email || !data.subject || data.message.length < 10) {
            showFeedback(feedback, 'Please fill in all fields. Message must be at least 10 characters.', false);
            return;
        }

        await submitForm('api/contact.php', data, feedback, () => form.reset());
    });
}

/* Dashboard */
function initDashboard() {
    const panels = document.querySelectorAll('.dashboard-panel');
    const navLinks = document.querySelectorAll('[data-panel]');

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const panel = link.dataset.panel;
            panels.forEach(p => p.hidden = p.id !== 'panel-' + panel);
            navLinks.forEach(l => l.classList.toggle('active', l.dataset.panel === panel));
        });
    });

    loadUserProfile();
    loadDonationHistory();
    loadDonationAnalytics();
    initDashboardWidget();
    initDashboardForms();
}

/* Dashboard Date, Time & Weather */
function initDashboardWidget() {
    const dateEl = document.getElementById('widget-date');
    const timeEl = document.getElementById('widget-time');
    const weatherEl = document.getElementById('widget-weather');
    const weatherIcon = document.getElementById('widget-weather-icon');

    if (!dateEl) return;

    function updateDateTime() {
        const now = new Date();
        dateEl.textContent = now.toLocaleDateString('en-GB', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
            timeZone: 'Africa/Accra',
        });
        timeEl.textContent = now.toLocaleTimeString('en-GB', {
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true,
            timeZone: 'Africa/Accra',
        });
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);

    const weatherCodes = {
        0: { text: 'Clear sky', icon: 'fa-sun' },
        1: { text: 'Mainly clear', icon: 'fa-sun' },
        2: { text: 'Partly cloudy', icon: 'fa-cloud-sun' },
        3: { text: 'Overcast', icon: 'fa-cloud' },
        45: { text: 'Foggy', icon: 'fa-smog' },
        48: { text: 'Foggy', icon: 'fa-smog' },
        51: { text: 'Light drizzle', icon: 'fa-cloud-rain' },
        61: { text: 'Rain', icon: 'fa-cloud-showers-heavy' },
        63: { text: 'Rain', icon: 'fa-cloud-showers-heavy' },
        80: { text: 'Rain showers', icon: 'fa-cloud-rain' },
        95: { text: 'Thunderstorm', icon: 'fa-bolt' },
    };

    fetch('https://api.open-meteo.com/v1/forecast?latitude=5.61&longitude=-0.28&current=temperature_2m,weather_code&timezone=Africa/Accra')
        .then(r => r.json())
        .then(data => {
            const temp = Math.round(data.current.temperature_2m);
            const code = data.current.weather_code;
            const info = weatherCodes[code] || { text: 'Partly cloudy', icon: 'fa-cloud-sun' };
            weatherEl.textContent = `${temp}°C · ${info.text}`;
            if (weatherIcon) weatherIcon.className = 'fas ' + info.icon;
        })
        .catch(() => { weatherEl.textContent = 'Accra, Ghana'; });
}

/* Donation analytics by cause */
async function loadDonationAnalytics() {
    const container = document.getElementById('donation-analytics');
    if (!container) return;

    try {
        const response = await fetch('api/donate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'analytics' }),
        });
        const result = await response.json();

        if (!result.success || !result.by_cause.length) {
            container.innerHTML = '<p style="color:var(--text-light);">No donation data yet. Make your first donation to see analytics.</p>';
            return;
        }

        const maxAmount = Math.max(...result.by_cause.map(c => parseFloat(c.total_amount)));
        const causeColors = {
            'Ocean Cleanup': '#0d4f6e',
            'Recycling Programs': '#1a7a4c',
            'Wildlife Protection': '#27ae60',
            'Community Awareness': '#f39c12',
            'Policy Advocacy': '#8e44ad',
        };

        let html = `<div class="analytics-summary">
            <div class="analytics-total-card">
                <span class="analytics-total-label">Total Donated</span>
                <span class="analytics-total-value">GHS ${parseFloat(result.total).toFixed(2)}</span>
            </div>
        </div>
        <div class="analytics-bars">`;

        result.by_cause.forEach(item => {
            const amount = parseFloat(item.total_amount);
            const pct = maxAmount > 0 ? (amount / maxAmount) * 100 : 0;
            const color = causeColors[item.cause] || '#1a7a4c';
            html += `
                <div class="analytics-bar-item">
                    <div class="analytics-bar-header">
                        <span class="analytics-bar-label">${item.cause}</span>
                        <span class="analytics-bar-value">GHS ${amount.toFixed(2)} <small>(${item.donation_count} donation${item.donation_count > 1 ? 's' : ''})</small></span>
                    </div>
                    <div class="analytics-bar-track">
                        <div class="analytics-bar-fill" style="width:${pct}%;background:${color};"></div>
                    </div>
                </div>`;
        });

        html += '</div>';

        if (result.by_payment && result.by_payment.length) {
            html += '<div class="analytics-payment-row">';
            result.by_payment.forEach(p => {
                const label = p.payment_method === 'momo' ? 'Mobile Money' : 'Bank Transfer';
                html += `<div class="analytics-payment-chip"><strong>${label}</strong> GHS ${parseFloat(p.total).toFixed(2)}</div>`;
            });
            html += '</div>';
        }

        container.innerHTML = html;
    } catch {
        container.innerHTML = '<p style="color:var(--text-light);">Unable to load donation analytics.</p>';
    }
}

async function loadUserProfile() {
    try {
        const response = await fetch('api/crud.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'read' }),
        });
        const result = await response.json();
        if (!result.success) return;

        const user = result.user;
        const fullName = user.first_name + ' ' + user.last_name;
        const fields = {
            'profile-firstname': user.first_name,
            'profile-lastname': user.last_name,
            'profile-email': user.email,
            'display-visitor-id': user.visitor_id,
            'display-visitor-id-2': user.visitor_id,
            'display-name': fullName,
            'display-name-2': fullName,
            'display-email': user.email,
            'display-joined': new Date(user.created_at).toLocaleDateString(),
            'display-donations': 'GHS ' + parseFloat(user.donation_total).toFixed(2),
            'display-donation-count': user.donation_count,
        };

        Object.entries(fields).forEach(([id, value]) => {
            const el = document.getElementById(id);
            if (el) {
                if (el.tagName === 'INPUT') el.value = value;
                else el.textContent = value;
            }
        });

        if (user.profile_photo) {
            setProfilePhoto(user.profile_photo);
        }

        const bankRef = document.getElementById('bank-reference');
        if (bankRef) bankRef.textContent = user.email;
    } catch { /* silent */ }
}

function setProfilePhoto(url) {
    const ids = ['dashboard-profile-photo', 'profile-photo-preview-img'];
    const placeholders = ['profile-photo-placeholder', 'profile-photo-preview-placeholder'];

    ids.forEach((id, i) => {
        const img = document.getElementById(id);
        const placeholder = document.getElementById(placeholders[i]);
        if (img) {
            img.src = url + '?t=' + Date.now();
            img.hidden = false;
        }
        if (placeholder) placeholder.hidden = true;
    });
}

async function loadDonationHistory() {
    const tbody = document.getElementById('donation-tbody');
    if (!tbody) return;

    try {
        const response = await fetch('api/donate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'history' }),
        });
        const result = await response.json();

        if (!result.success || !result.donations.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#6c7a89;">No donations yet.</td></tr>';
            return;
        }

        tbody.innerHTML = result.donations.map(d => {
            const payment = d.payment_method === 'momo'
                ? `MoMo (${d.momo_network || '-'})`
                : 'Bank Transfer';
            return `
            <tr>
                <td>#${d.id}</td>
                <td>GHS ${parseFloat(d.amount).toFixed(2)}</td>
                <td>${d.cause || '-'}</td>
                <td>${payment}</td>
                <td>${new Date(d.created_at).toLocaleDateString()}</td>
                <td><button class="btn btn-danger btn-sm" onclick="deleteDonation(${d.id})"><i class="fas fa-trash"></i></button></td>
            </tr>`;
        }).join('');

        const totalEl = document.getElementById('donation-total-display');
        if (totalEl) totalEl.textContent = 'GHS ' + parseFloat(result.total).toFixed(2);
    } catch { /* silent */ }
}

function initDashboardForms() {
    document.getElementById('profile-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const feedback = document.getElementById('profile-feedback');
        await submitForm('api/crud.php', {
            action: 'update',
            first_name: document.getElementById('profile-firstname').value.trim(),
            last_name: document.getElementById('profile-lastname').value.trim(),
            email: document.getElementById('profile-email').value.trim(),
        }, feedback, () => loadUserProfile());
    });

    document.getElementById('password-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const feedback = document.getElementById('password-feedback');
        await submitForm('api/crud.php', {
            action: 'change_password',
            current_password: document.getElementById('current-password').value,
            new_password: document.getElementById('new-password').value,
            confirm_password: document.getElementById('confirm-new-password').value,
        }, feedback, () => e.target.reset());
    });

    const paymentMethod = document.getElementById('donate-payment-method');
    const bankPanel = document.getElementById('bank-details-panel');
    const momoPanel = document.getElementById('momo-details-panel');

    paymentMethod?.addEventListener('change', () => {
        const method = paymentMethod.value;
        if (bankPanel) bankPanel.hidden = method !== 'bank';
        if (momoPanel) momoPanel.hidden = method !== 'momo';
    });

    document.getElementById('donate-form-dashboard')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const feedback = document.getElementById('donate-feedback');
        const method = document.getElementById('donate-payment-method').value;
        const momoNetwork = document.querySelector('input[name="momo_network"]:checked');

        const payload = {
            amount: document.getElementById('donate-amount').value,
            cause: document.getElementById('donate-cause').value,
            payment_method: method,
            momo_network: momoNetwork ? momoNetwork.value : '',
            momo_number: document.getElementById('momo-number')?.value || '',
        };

        if (!payload.cause) {
            showFeedback(feedback, 'Please select a donation cause.', false);
            return;
        }
        if (!method) {
            showFeedback(feedback, 'Please select a payment method.', false);
            return;
        }
        if (method === 'momo' && (!momoNetwork || !payload.momo_number)) {
            showFeedback(feedback, 'Please select a MoMo network and enter your number.', false);
            return;
        }

        await submitForm('api/donate.php', payload, feedback, () => {
            e.target.reset();
            if (bankPanel) bankPanel.hidden = true;
            if (momoPanel) momoPanel.hidden = true;
            loadDonationHistory();
            loadUserProfile();
            loadDonationAnalytics();
        });
    });

    document.getElementById('photo-upload-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('profile-photo-input');
        const feedback = document.getElementById('photo-feedback');
        const btn = document.getElementById('photo-upload-btn');

        if (!input?.files?.length) {
            showFeedback(feedback, 'Please select a photo first.', false);
            return;
        }

        const formData = new FormData();
        formData.append('profile_photo', input.files[0]);

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

        try {
            const response = await fetch('api/upload-photo.php', { method: 'POST', body: formData });
            const result = await response.json();
            showFeedback(feedback, result.message, result.success);
            if (result.success && result.photo_url) {
                setProfilePhoto(result.photo_url);
                input.value = '';
            }
        } catch {
            showFeedback(feedback, 'Upload failed. Please try again.', false);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-camera"></i> Upload Photo';
        }
    });

    document.getElementById('profile-photo-input')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            const img = document.getElementById('profile-photo-preview-img');
            const placeholder = document.getElementById('profile-photo-preview-placeholder');
            if (img) {
                img.src = ev.target.result;
                img.hidden = false;
            }
            if (placeholder) placeholder.hidden = true;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('delete-account-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!confirm('Are you sure you want to permanently delete your account? This cannot be undone.')) return;

        const feedback = document.getElementById('delete-feedback');
        const result = await submitForm('api/crud.php', {
            action: 'delete_account',
            password: document.getElementById('delete-password').value,
        }, feedback, (r) => {
            setTimeout(() => window.location.href = r.redirect || 'index.php', 2000);
        });
    });
}

async function deleteDonation(id) {
    if (!confirm('Delete this donation record?')) return;
    await submitForm('api/crud.php', { action: 'delete_donation', donation_id: id }, null, () => {
        loadDonationHistory();
        loadUserProfile();
        loadDonationAnalytics();
    });
}
