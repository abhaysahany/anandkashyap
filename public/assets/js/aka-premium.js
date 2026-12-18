/* ==========================================================================
   Anand Kashyap & Associates — Premium Frontend Interactions
   ========================================================================== */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Preloader
    const preloader = document.getElementById('aka-preloader');
    function hidePreloader() {
        if (preloader && !preloader.classList.contains('is-hidden')) {
            preloader.classList.add('is-hidden');
        }
    }
    window.addEventListener('load', hidePreloader);
    setTimeout(hidePreloader, 1200);

    // 2. Sticky Header & Back-to-Top
    const header = document.getElementById('aka-header');
    const backToTop = document.getElementById('aka-back-to-top');

    function handleScroll() {
        const y = window.scrollY || window.pageYOffset;
        if (header) {
            header.classList.toggle('is-scrolled', y > 40);
        }
        if (backToTop) {
            backToTop.classList.toggle('is-visible', y > 400);
        }
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth'
            });
        });
    }

    // 3. Mobile Navigation Drawer
    const drawer = document.getElementById('aka-mobile-drawer');
    const openBtn = document.getElementById('aka-mobile-open');
    const closeBtn = document.getElementById('aka-mobile-close');
    const backdrop = document.getElementById('aka-mobile-backdrop');

    function setDrawer(open) {
        if (!drawer) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
    if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) {
            setDrawer(false);
        }
    });

    // 4. Scroll Reveal Animations
    const revealEls = document.querySelectorAll('.aka-reveal');
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    }

    // 5. Verified Statistics Count-Up
    const counters = document.querySelectorAll('[data-count]');
    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) return;
        if (prefersReducedMotion) {
            el.textContent = target.toLocaleString();
            return;
        }
        const duration = 1200;
        const start = performance.now();
        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString();
            }
        }
        requestAnimationFrame(step);
    }

    if (counters.length > 0) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            counters.forEach(animateCounter);
        } else {
            const counterObserver = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.3 }
            );
            counters.forEach((el) => counterObserver.observe(el));
        }
    }

    // 6. Interactive FAQ Accordion
    const faqItems = document.querySelectorAll('.aka-faq-item');
    faqItems.forEach((item) => {
        const trigger = item.querySelector('.aka-faq-trigger');
        const panel = item.querySelector('.aka-faq-panel');
        if (!trigger || !panel) return;

        if (item.classList.contains('is-open')) {
            panel.style.maxHeight = panel.scrollHeight + 'px';
        }

        trigger.addEventListener('click', function () {
            const isOpen = item.classList.contains('is-open');

            // Close siblings for clean editorial accordion behavior
            faqItems.forEach((other) => {
                if (other !== item && other.classList.contains('is-open')) {
                    other.classList.remove('is-open');
                    const otherTrigger = other.querySelector('.aka-faq-trigger');
                    const otherPanel = other.querySelector('.aka-faq-panel');
                    if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
                    if (otherPanel) otherPanel.style.maxHeight = null;
                }
            });

            item.classList.toggle('is-open', !isOpen);
            trigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
            panel.style.maxHeight = !isOpen ? panel.scrollHeight + 'px' : null;
        });
    });
})();


/* ==========================================================================
   MASTER UPGRADE: Scroll Progress, Filters, Tabs, Tilt, Timeline, Modal & Carousel
   ========================================================================== */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isTouch = window.matchMedia('(hover: none)').matches;

    // 1. Scroll Progress Bar
    const progressBar = document.getElementById('aka-scroll-progress');
    if (progressBar) {
        window.addEventListener('scroll', function () {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
            progressBar.style.width = Math.min(100, Math.max(0, scrolled)) + '%';
        }, { passive: true });
    }

    // 2. Hamburger-to-Close Visual Sync
    const openBtn = document.getElementById('aka-mobile-open');
    const drawer = document.getElementById('aka-mobile-drawer');
    if (openBtn && drawer) {
        const syncHamburger = () => {
            openBtn.classList.toggle('is-active', drawer.classList.contains('is-open'));
        };
        const observer = new MutationObserver(syncHamburger);
        observer.observe(drawer, { attributes: true, attributeFilter: ['class'] });
    }

    // 3. Category Filter Bars (Practice Areas & Insights)
    document.querySelectorAll('[data-filter-group]').forEach((bar) => {
        const targetSelector = bar.getAttribute('data-filter-group');
        const buttons = bar.querySelectorAll('.aka-filter-btn');
        const items = document.querySelectorAll(targetSelector);

        buttons.forEach((btn) => {
            btn.addEventListener('click', function () {
                const filter = btn.getAttribute('data-filter');
                buttons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                items.forEach((item) => {
                    const cat = item.getAttribute('data-category');
                    const match = filter === 'all' || cat === filter;
                    item.classList.toggle('is-hidden', !match);
                });
            });
        });
    });

    // 4. Restrained 3D Tilt on Desktop
    if (!prefersReducedMotion && !isTouch) {
        document.querySelectorAll('.aka-tilt-card').forEach((card) => {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 4).toFixed(2)}deg) rotateY(${(x * 4).toFixed(2)}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', function () {
                card.style.transform = '';
            });
        });
    }

    // 5. Why Choose Us Interactive Tabs
    const tabBtns = document.querySelectorAll('.aka-why-tab-btn');
    const tabPanels = document.querySelectorAll('.aka-why-tab-panel');
    tabBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-tab');
            tabBtns.forEach((b) => {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });
            tabPanels.forEach((p) => p.classList.remove('is-active'));

            btn.classList.add('is-active');
            btn.setAttribute('aria-selected', 'true');
            const panel = document.getElementById(target);
            if (panel) panel.classList.add('is-active');
        });
    });

    // 6. Interactive 5-Step Timeline
    const timelineSteps = document.querySelectorAll('.aka-timeline-step');
    timelineSteps.forEach((step) => {
        step.addEventListener('click', function () {
            timelineSteps.forEach((s) => s.classList.remove('is-active'));
            step.classList.add('is-active');
        });
    });

    // 7. Team Profile Modal
    const teamModal = document.getElementById('aka-team-modal');
    if (teamModal) {
        const mImg = document.getElementById('aka-modal-img');
        const mRole = document.getElementById('aka-modal-role');
        const mName = document.getElementById('aka-modal-name');
        const mCreds = document.getElementById('aka-modal-creds');
        const mBio = document.getElementById('aka-modal-bio');
        const mClose = document.getElementById('aka-modal-close');

        function closeTeamModal() {
            teamModal.classList.remove('is-open');
            teamModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.aka-team-card').forEach((card) => {
            const trigger = card.querySelector('.aka-team-profile-btn');
            if (!trigger) return;
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (mImg) mImg.src = card.getAttribute('data-team-img') || '';
                if (mImg) mImg.alt = card.getAttribute('data-team-name') || '';
                if (mRole) mRole.textContent = card.getAttribute('data-team-role') || '';
                if (mName) mName.textContent = card.getAttribute('data-team-name') || '';
                if (mCreds) mCreds.textContent = card.getAttribute('data-team-creds') || '';
                if (mBio) mBio.textContent = card.getAttribute('data-team-bio') || '';

                teamModal.classList.add('is-open');
                teamModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });
        });

        if (mClose) mClose.addEventListener('click', closeTeamModal);
        teamModal.addEventListener('click', function (e) {
            if (e.target === teamModal) closeTeamModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && teamModal.classList.contains('is-open')) {
                closeTeamModal();
            }
        });
    }

    // 8. Client Standards Carousel
    const carousel = document.getElementById('aka-standards-carousel');
    if (carousel) {
        const slides = carousel.querySelectorAll('.aka-carousel-slide');
        const dots = carousel.querySelectorAll('.aka-carousel-dot');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        let current = 0;

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
            dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
        }

        if (prevBtn) prevBtn.addEventListener('click', () => showSlide(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
    }
})();


/* ==========================================================================
   Unique Animation Observer for Custom Section Classes & Staggered Delays
   ========================================================================== */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const animSelectors = '.aka-anim-stat, .aka-anim-curtain, .aka-anim-from-right, .aka-anim-from-left, .aka-anim-flip, .aka-anim-zoom-settle, .aka-timeline-track';
    const targets = document.querySelectorAll(animSelectors);

    // Apply subtle staggered transition delays to sibling cards in grids
    document.querySelectorAll('.aka-stats-grid, .aka-practice-showcase, .aka-team-grid, .aka-timeline-track, .aka-faq-list').forEach((container) => {
        Array.from(container.children).forEach((child, idx) => {
            if (!child.classList.contains('aka-timeline-line')) {
                child.style.transitionDelay = (idx * 0.09) + 's';
            }
        });
    });

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
    } else {
        const obs = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.14, rootMargin: '0px 0px -30px 0px' }
        );
        targets.forEach((el) => obs.observe(el));
    }
})();


/* ==========================================================================
   Section 08 (#approach) Mouse-Move Interactive Constellation & Spotlight
   ========================================================================== */
(function () {
    'use strict';

    const section = document.getElementById('approach');
    const canvas = document.getElementById('aka-approach-canvas');
    if (!section || !canvas) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let width = 0;
    let height = 0;
    const mouse = { x: null, y: null, active: false };
    const nodes = [];
    const NODE_COUNT = 34;

    function resize() {
        const rect = section.getBoundingClientRect();
        width = canvas.width = rect.width;
        height = canvas.height = rect.height;
    }

    function initNodes() {
        nodes.length = 0;
        for (let i = 0; i < NODE_COUNT; i++) {
            nodes.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.35,
                vy: (Math.random() - 0.5) * 0.35,
                r: Math.random() * 1.6 + 1.1
            });
        }
    }

    section.addEventListener('mousemove', function (e) {
        const rect = section.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
        mouse.active = true;
        section.style.setProperty('--mx', mouse.x + 'px');
        section.style.setProperty('--my', mouse.y + 'px');
    });

    section.addEventListener('mouseleave', function () {
        mouse.active = false;
    });

    function draw() {
        ctx.clearRect(0, 0, width, height);

        for (let i = 0; i < nodes.length; i++) {
            const n = nodes[i];
            n.x += n.vx;
            n.y += n.vy;

            if (n.x < 0 || n.x > width) n.vx *= -1;
            if (n.y < 0 || n.y > height) n.vy *= -1;

            // Gentle attraction toward cursor on mouse move
            if (mouse.active && mouse.x !== null) {
                const dx = mouse.x - n.x;
                const dy = mouse.y - n.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 190 && dist > 1) {
                    n.x += (dx / dist) * 0.45;
                    n.y += (dy / dist) * 0.45;
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = `rgba(197, 161, 108, ${(1 - dist / 190) * 0.38})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }

            // Connect nearby nodes
            for (let j = i + 1; j < nodes.length; j++) {
                const m = nodes[j];
                const d = Math.hypot(n.x - m.x, n.y - m.y);
                if (d < 130) {
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(m.x, m.y);
                    ctx.strokeStyle = `rgba(197, 161, 108, ${(1 - d / 130) * 0.16})`;
                    ctx.lineWidth = 0.8;
                    ctx.stroke();
                }
            }

            ctx.beginPath();
            ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(197, 161, 108, 0.55)';
            ctx.fill();
        }

        requestAnimationFrame(draw);
    }

    resize();
    initNodes();
    window.addEventListener('resize', () => {
        resize();
        initNodes();
    });
    requestAnimationFrame(draw);
})();
