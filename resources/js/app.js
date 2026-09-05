import EmblaCarousel from 'embla-carousel'
import AutoScroll from 'embla-carousel-auto-scroll'

/**
 * Initialize Embla Carousel for carousels / marquee strips
 */
function initEmbla() {
    const emblaNode = document.querySelector('.embla__viewport')
    if (emblaNode) {
        const options = { loop: true }
        const plugins = [
            AutoScroll({ 
                playOnInit: true, 
                speed: 1,
                stopOnInteraction: false
            })
        ]
        EmblaCarousel(emblaNode, options, plugins)
    }
}

/**
 * Disable browser autofill globally across all input boxes and forms.
 */
function disableAutofill(container = document) {
    const root = container.querySelectorAll ? container : document;
    
    // 1. Set autocomplete="off" on all form elements
    const forms = root.querySelectorAll('form');
    forms.forEach(form => {
        form.setAttribute('autocomplete', 'off');
    });

    // 2. Set autocomplete="off" or "new-password" on input elements
    const inputs = root.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]):not([type="file"])');
    inputs.forEach(input => {
        const type = input.getAttribute('type');
        if (type === 'password') {
            input.setAttribute('autocomplete', 'new-password');
        } else {
            input.setAttribute('autocomplete', 'off');
        }
    });
}

function initAutofillPrevention() {
    disableAutofill();

    // Ensure focused inputs strictly retain autocomplete="off" / "new-password"
    document.addEventListener('focusin', (e) => {
        if (e.target && e.target.tagName === 'INPUT') {
            const type = e.target.getAttribute('type');
            if (!['hidden', 'submit', 'button', 'checkbox', 'radio', 'file'].includes(type)) {
                if (type === 'password') {
                    e.target.setAttribute('autocomplete', 'new-password');
                } else {
                    e.target.setAttribute('autocomplete', 'off');
                }
            }
        }
    }, true);

    // Watch for dynamically added inputs (Livewire modals, components, morph updates)
    const observer = new MutationObserver((mutations) => {
        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === 1) {
                    if (node.tagName === 'INPUT') {
                        const type = node.getAttribute('type');
                        if (!['hidden', 'submit', 'button', 'checkbox', 'radio', 'file'].includes(type)) {
                            node.setAttribute('autocomplete', type === 'password' ? 'new-password' : 'off');
                        }
                    } else if (node.querySelectorAll) {
                        disableAutofill(node);
                    }
                }
            }
        }
    });

    if (document.body) {
        observer.observe(document.body, { childList: true, subtree: true });
    }
}

/**
 * Desktop Navigation Dropdowns
 */
function initDesktopDropdowns() {
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    if (!dropdowns.length) return;

    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector('.dropdown-trigger');
        if (trigger && !trigger.dataset.bound) {
            trigger.dataset.bound = 'true';
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isActive = dropdown.classList.toggle('active');
                trigger.setAttribute('aria-expanded', isActive ? 'true' : 'false');
                dropdowns.forEach(other => {
                    if (other !== dropdown) {
                        other.classList.remove('active');
                        const otherTrigger = other.querySelector('.dropdown-trigger');
                        if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        }

        const menu = dropdown.querySelector('.dropdown-menu');
        if (menu && !menu.dataset.bound) {
            menu.dataset.bound = 'true';
            menu.addEventListener('click', (e) => {
                if (!e.target.closest('a')) {
                    e.stopPropagation();
                }
            });
        }
    });

    if (!window._dropdownGlobalListeners) {
        window._dropdownGlobalListeners = true;

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-dropdown')) {
                document.querySelectorAll('.nav-dropdown.active').forEach(d => {
                    d.classList.remove('active');
                    const t = d.querySelector('.dropdown-trigger');
                    if (t) t.setAttribute('aria-expanded', 'false');
                });
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.nav-dropdown.active').forEach(d => {
                    d.classList.remove('active');
                    const t = d.querySelector('.dropdown-trigger');
                    if (t) t.setAttribute('aria-expanded', 'false');
                });
            }
        });
    }
}

/**
 * Mobile Drawer & Burger Navigation
 */
function initMobileNav() {
    const burger = document.getElementById('burgerBtn');
    const mobileNav = document.getElementById('mobileNav');
    if (!burger || !mobileNav) return;

    const setMobileMenu = (open) => {
        if (open) {
            window.scrollTo({ top: 0, behavior: 'instant' });
            mobileNav.classList.add('open');
            burger.classList.add('open');
            burger.setAttribute('aria-expanded', 'true');
            document.documentElement.classList.add('menu-locked');
            document.body.classList.add('menu-locked');
        } else {
            mobileNav.classList.remove('open');
            burger.classList.remove('open');
            burger.setAttribute('aria-expanded', 'false');
            document.documentElement.classList.remove('menu-locked');
            document.body.classList.remove('menu-locked');
        }
    };

    if (!burger.dataset.bound) {
        burger.dataset.bound = 'true';
        burger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !mobileNav.classList.contains('open');
            setMobileMenu(isOpen);
        });

        mobileNav.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                setMobileMenu(false);
            });
        });
    }
}

/**
 * Mobile Accordions
 */
function initMobileAccordions() {
    const setupMobileAccordion = (btnId, contentId) => {
        const btn = document.getElementById(btnId);
        const content = document.getElementById(contentId);
        if (btn && content && !btn.dataset.bound) {
            btn.dataset.bound = 'true';
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isExpanded = btn.classList.toggle('expanded');
                content.classList.toggle('open', isExpanded);
            });
        }
    };

    setupMobileAccordion('mobileServicesBtn', 'mobileServicesContent');
    setupMobileAccordion('mobilePortfolioBtn', 'mobilePortfolioContent');
}

/**
 * Header Scroll Shadow and Active Nav on Scroll
 */
function initHeaderScroll() {
    const mainHeader = document.getElementById('mainHeader');
    if (!mainHeader) return;

    const sections = document.querySelectorAll('section[id]');
    const navAnchors = document.querySelectorAll('nav.links > a[href*="#"]');

    const handleScroll = () => {
        if (window.scrollY > 20) {
            mainHeader.style.boxShadow = '0 10px 30px -10px rgba(0,0,0,0.5)';
        } else {
            mainHeader.style.boxShadow = 'none';
        }

        if (sections.length && navAnchors.length) {
            let current = '';
            sections.forEach(sec => {
                const top = sec.offsetTop - 140;
                if (window.pageYOffset >= top) {
                    current = sec.getAttribute('id');
                }
            });

            navAnchors.forEach(a => {
                const href = a.getAttribute('href');
                if (href && href.includes('#' + current) && current) {
                    a.classList.add('active');
                } else if (current) {
                    a.classList.remove('active');
                }
            });
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

/**
 * Reveal animations on scroll
 */
function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');
    if (!reveals.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('in');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    reveals.forEach(el => io.observe(el));
}

/**
 * Parallax effect for About Us solar farm image & badge
 */
function initParallax() {
    const aboutPhoto = document.getElementById('aboutPhotoContainer');
    const aboutImg = document.getElementById('aboutParallaxImg');
    const aboutBadge = document.getElementById('aboutParallaxBadge');
    if (!aboutPhoto || !aboutImg) return;

    let parallaxTicking = false;
    const updateAboutParallax = () => {
        if (aboutPhoto && aboutImg) {
            const rect = aboutPhoto.getBoundingClientRect();
            const windowH = window.innerHeight;
            if (rect.top < windowH && rect.bottom > 0) {
                const progress = (windowH - rect.top) / (windowH + rect.height);
                const moveY = (progress - 0.5) * 60;
                aboutImg.style.transform = `translate3d(0, ${moveY.toFixed(2)}px, 0) scale(1.12)`;

                if (aboutBadge && window.innerWidth > 860) {
                    const badgeMoveY = (progress - 0.5) * -24;
                    aboutBadge.style.transform = `translate3d(0, ${badgeMoveY.toFixed(2)}px, 0)`;
                }
            }
        }
        parallaxTicking = false;
    };

    window.addEventListener('scroll', () => {
        if (!parallaxTicking) {
            requestAnimationFrame(updateAboutParallax);
            parallaxTicking = true;
        }
    }, { passive: true });

    updateAboutParallax();
}

/**
 * ISO Certificate Modal
 */
function initIsoModal() {
    const modal = document.getElementById('isoCertificateModal');
    if (!modal) return;

    const triggers = document.querySelectorAll('#isoModalTrigger, #mobileIsoModalTrigger');
    const closeBtns = document.querySelectorAll('#isoModalCloseBtn, #isoModalMobileCloseBtn');

    const openModal = (e) => {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-locked');

        // Close mobile drawer if open
        const mobileNav = document.getElementById('mobileNav');
        const burger = document.getElementById('burgerBtn');
        if (mobileNav && mobileNav.classList.contains('open')) {
            mobileNav.classList.remove('open');
            if (burger) {
                burger.classList.remove('open');
                burger.setAttribute('aria-expanded', 'false');
            }
            document.documentElement.classList.remove('menu-locked');
        }
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-locked');
    };

    triggers.forEach(trigger => {
        if (!trigger.dataset.bound) {
            trigger.dataset.bound = 'true';
            trigger.addEventListener('click', openModal);
        }
    });

    closeBtns.forEach(btn => {
        if (!btn.dataset.bound) {
            btn.dataset.bound = 'true';
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                closeModal();
            });
        }
    });

    if (!modal.dataset.bound) {
        modal.dataset.bound = 'true';
        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target.classList.contains('iso-modal-container')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    }
}

/**
 * Bootstrap all interactive features
 */
function initAll() {
    initEmbla();
    initAutofillPrevention();
    initDesktopDropdowns();
    initMobileNav();
    initMobileAccordions();
    initHeaderScroll();
    initScrollReveal();
    initParallax();
    initIsoModal();
}

document.addEventListener('DOMContentLoaded', initAll);
document.addEventListener('livewire:navigated', initAll);

