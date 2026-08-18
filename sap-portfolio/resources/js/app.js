// ─────────────────────────────────────────────────────────
// Yuda Hernawan — Portfolio Animations
// Windows 11 fluent motion + Nissan Skyline Bayside theme
// ─────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    // initParticles(); // Disabled: canvas particle network caused the screen to lag/jitter
    initReveal();
    initTyping();
    initScrollProgress();
    initSpotlight();
    initSkillBars();
    initSkillOrbit();
    initRings();
    initCounters();
    initNavbar();
    initCodeTyping();
    initSmoothAnchors();
});

/* ─────────────────────────────────────────────────────────
   Theme: light / dark / system (default system)
───────────────────────────────────────────────────────── */
function initTheme() {
    const root = document.documentElement;
    const toggle = document.querySelector('[data-theme-toggle]');
    const saved = localStorage.getItem('theme'); // null → system

    function apply(theme) {
        root.classList.remove('light', 'dark');
        if (theme === 'system') {
            const sys = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            root.classList.add(sys);
        } else {
            root.classList.add(theme);
        }
    }

    apply(saved || 'system');

    toggle?.addEventListener('click', () => {
        const current = root.classList.contains('dark') ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', next);
        animateToggle(next);
        apply(next);
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem('theme')) {
            apply(e.matches ? 'dark' : 'light');
        }
    });
}

function animateToggle(theme) {
    const x = document.createElement('div');
    x.style.cssText = `position:fixed;inset:0;z-index:9998;pointer-events:none;
        background:radial-gradient(circle at 50% 50%, transparent 0%,
        ${theme === 'dark' ? '#0b1526' : '#eef3fa'} 100%);opacity:0.35;
        transition:opacity .6s ease;`;
    document.body.appendChild(x);
    requestAnimationFrame(() => {
        x.style.opacity = '0';
        setTimeout(() => x.remove(), 700);
    });
}

/* ─────────────────────────────────────────────────────────
   Particle network canvas — DISABLED (caused screen jitter).
   Re-enable by un-commenting this function and its call above.
───────────────────────────────────────────────────────── */
/* function initParticles() {
    const canvas = document.getElementById('particles');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let particles = [];
    let w, h;

    function resize() {
        w = canvas.width = window.innerWidth;
        h = canvas.height = window.innerHeight;
    }

    function makeParticles() {
        const count = Math.min(70, Math.floor(w * h / 22000));
        particles = Array.from({ length: count }, () => ({
            x: Math.random() * w,
            y: Math.random() * h,
            vx: (Math.random() - 0.5) * 0.35,
            vy: (Math.random() - 0.5) * 0.35,
            r: Math.random() * 1.8 + 0.6,
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, w, h);
        const isDark = document.documentElement.classList.contains('dark');
        const base = isDark ? '129, 169, 228' : '2, 79, 161';

        for (const p of particles) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${base}, ${isDark ? 0.35 : 0.25})`;
            ctx.fill();
        }

        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const a = particles[i], b = particles[j];
                const dx = a.x - b.x, dy = a.y - b.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 140) {
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.strokeStyle = `rgba(${base}, ${(1 - dist / 140) * (isDark ? 0.22 : 0.14)})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(draw);
    }

    function step() {
        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < -20) p.x = w + 20;
            if (p.x > w + 20) p.x = -20;
            if (p.y < -20) p.y = h + 20;
            if (p.y > h + 20) p.y = -20;
        }
    }

    resize();
    makeParticles();
    window.addEventListener('resize', () => { resize(); makeParticles(); });

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        draw();
        ctx.clearRect(0, 0, w, h);
        return;
    }
    (function loop() {
        step();
        draw();
    })();
}
*/
/* ─────────────────────────────────────────────────────────
   Scroll reveal — IntersectionObserver
───────────────────────────────────────────────────────── */
function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    // Map data-reveal-delay="300" → --reveal-delay: 300ms
    items.forEach((el) => {
        const delay = el.dataset.revealDelay;
        if (delay) el.style.setProperty('--reveal-delay', `${delay}ms`);
    });
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    items.forEach((el) => io.observe(el));
}

/* ─────────────────────────────────────────────────────────
   Typing effect (hero role)
───────────────────────────────────────────────────────── */
function initTyping() {
    const el = document.querySelector('[data-typing]');
    if (!el) return;
    const roles = JSON.parse(el.dataset.typing);
    let roleIndex = 0, charIndex = 0, deleting = false;
    const cursor = document.createElement('span');
    cursor.className = 'typing-cursor';
    el.after(cursor);

    function tick() {
        const role = roles[roleIndex];
        if (deleting) {
            charIndex--;
            el.textContent = role.slice(0, charIndex);
            if (charIndex <= 0) {
                deleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                setTimeout(tick, 350);
                return;
            }
            setTimeout(tick, 30);
        } else {
            charIndex++;
            el.textContent = role.slice(0, charIndex);
            if (charIndex === role.length) {
                setTimeout(() => {
                    deleting = true;
                    tick();
                }, 2200);
                return;
            }
            setTimeout(tick, 55);
        }
    }
    setTimeout(tick, 900);
}

/* ─────────────────────────────────────────────────────────
   Scroll progress bar
───────────────────────────────────────────────────────── */
function initScrollProgress() {
    const bar = document.querySelector('.scroll-progress');
    if (!bar) return;
    const update = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.transform = `scaleX(${docHeight > 0 ? scrollTop / docHeight : 0})`;
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
}

/* ─────────────────────────────────────────────────────────
   Cursor spotlight
───────────────────────────────────────────────────────── */
function initSpotlight() {
    const spot = document.querySelector('.spotlight');
    if (!spot) return;
    let targetX = 0, targetY = 0, x = 0, y = 0;
    window.addEventListener('mousemove', (e) => {
        targetX = e.clientX;
        targetY = e.clientY;
    }, { passive: true });
    (function loop() {
        x += (targetX - x) * 0.08;
        y += (targetY - y) * 0.08;
        spot.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
        requestAnimationFrame(loop);
    })();
}



/* ─────────────────────────────────────────────────────────
   Skill bars — animate width when visible
───────────────────────────────────────────────────────── */
function initSkillBars() {
    const section = document.querySelector('[data-skillbars]');
    if (!section) return;
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                document.querySelectorAll('.skill-bar-fill').forEach((fill) => {
                    fill.style.width = fill.dataset.width + '%';
                });
                io.disconnect();
            }
        });
    }, { threshold: 0.25 });
    io.observe(section);
}

/* ─────────────────────────────────────────────────────────
   Skill orbit — pause on hover
───────────────────────────────────────────────────────── */
function initSkillOrbit() {
    const stage = document.querySelector('.skill-orbit-stage');
    if (!stage) return;
    stage.addEventListener('mouseenter', () => {
        stage.querySelectorAll('.animate-orbit, .animate-orbit-reverse')
            .forEach((el) => el.style.animationPlayState = 'paused');
    });
    stage.addEventListener('mouseleave', () => {
        stage.querySelectorAll('.animate-orbit, .animate-orbit-reverse')
            .forEach((el) => el.style.animationPlayState = 'running');
    });
}

/* ─────────────────────────────────────────────────────────
   Proficiency rings — animate stroke
───────────────────────────────────────────────────────── */
function initRings() {
    const rings = document.querySelectorAll('[data-ring]');
    if (!rings.length) return;
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const circle = entry.target.querySelector('circle:last-of-type');
                const val = parseInt(entry.target.dataset.ring, 10);
                const C = 2 * Math.PI * parseFloat(circle.getAttribute('r'));
                circle.style.strokeDasharray = C;
                circle.style.strokeDashoffset = C * (1 - val / 100);
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });
    rings.forEach((r) => io.observe(r));
}

/* ─────────────────────────────────────────────────────────
   Stat counters
───────────────────────────────────────────────────────── */
function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseFloat(el.dataset.count);
            const suffix = el.dataset.suffix || '';
            const decimals = (el.dataset.decimals || '0').length;
            const dur = 1800;
            const start = performance.now();
            function frame(now) {
                const p = Math.min((now - start) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = (target * eased).toFixed(decimals) + suffix;
                if (p < 1) requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
            io.unobserve(el);
        });
    }, { threshold: 0.6 });
    counters.forEach((c) => io.observe(c));
}

/* ─────────────────────────────────────────────────────────
   Navbar — shrink on scroll
───────────────────────────────────────────────────────── */
function initNavbar() {
    const nav = document.querySelector('[data-nav]');
    if (!nav) return;
    const onScroll = () => {
        nav.classList.toggle('nav-scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

/* ─────────────────────────────────────────────────────────
   Code typing in hero window
───────────────────────────────────────────────────────── */
function initCodeTyping() {
    const lines = document.querySelectorAll('.code-line');
    lines.forEach((line, i) => {
        line.style.animationDelay = `${0.4 + i * 0.35}s`;
    });
}

/* ─────────────────────────────────────────────────────────
   Smooth anchor scrolling with offset
───────────────────────────────────────────────────────── */
function initSmoothAnchors() {
    document.querySelectorAll('a[href^="#"]').forEach((a) => {
        a.addEventListener('click', (e) => {
            const id = a.getAttribute('href');
            if (id.length < 2) return;
            const target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            const top = target.getBoundingClientRect().top + window.scrollY - 90;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });
}
