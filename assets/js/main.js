(function() {
    let lastTouchEnd = 0;
    const DOUBLE_TAP_DELAY = 300;
    
    document.addEventListener('touchend', function(event) {
        const now = Date.now();
        if (now - lastTouchEnd <= DOUBLE_TAP_DELAY) {
            event.preventDefault();
        }
        lastTouchEnd = now;
    }, { passive: false });
    
    const preventGesture = (e) => e.preventDefault();
    document.addEventListener('gesturestart', preventGesture, { passive: false });
    document.addEventListener('gesturechange', preventGesture, { passive: false });
    document.addEventListener('gestureend', preventGesture, { passive: false });
    
    document.addEventListener('selectstart', function(e) {
        const tag = e.target.tagName;
        if (tag !== 'INPUT' && tag !== 'TEXTAREA' && tag !== 'SELECT') {
            e.preventDefault();
        }
    }, { passive: false });
})();

function initSmoothScroll() {
    document.addEventListener('click', function(e) {
        const anchor = e.target.closest('a[href^="#"]');
        if (!anchor) return;
        
        const href = anchor.getAttribute('href');
        if (href === '#' || href === '#!') return;
        
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
            requestAnimationFrame(function() {
                const offsetTop = target.offsetTop - 70;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            });
        }
    }, { passive: false });
}

(function() {
    'use strict';
    
    let rafScheduled = false;
    let pendingUpdates = new Set();
    const elementCache = new WeakMap();
    const observerCache = new Map();
    
    function scheduleRAF(callback) {
        pendingUpdates.add(callback);
        if (!rafScheduled) {
            rafScheduled = true;
            requestAnimationFrame(() => {
                rafScheduled = false;
                const updates = Array.from(pendingUpdates);
                pendingUpdates.clear();
                updates.forEach(cb => {
                    try {
                        cb();
                    } catch (e) {}
                });
            });
        }
    }
    
    function getCachedElement(selector, parent = document) {
        if (!elementCache.has(parent)) {
            elementCache.set(parent, new Map());
        }
        const cache = elementCache.get(parent);
        if (!cache.has(selector)) {
            const el = parent.querySelector(selector);
            if (el) cache.set(selector, el);
            return el;
        }
        return cache.get(selector);
    }
    
    function optimizedThrottle(func, limit) {
        let lastRan = 0;
        let timeoutId = null;
        return function(...args) {
            const now = Date.now();
            const context = this;
            
            if (now - lastRan >= limit) {
                func.apply(context, args);
                lastRan = now;
            } else {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => {
                    func.apply(context, args);
                    lastRan = Date.now();
                }, limit - (now - lastRan));
            }
        };
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');
        
        initSmoothScroll();
        
        if (!hamburger || !navMenu) {
            return;
        }
    
    let overlay = document.querySelector('.menu-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'menu-overlay';
        document.body.appendChild(overlay);
    }
    
    let isMenuOpen = false;
    let escapeKeyHandler = null;
    
    function closeMenu() {
        if (!isMenuOpen) return;
        
        scheduleRAF(() => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
            isMenuOpen = false;
            
            if (escapeKeyHandler) {
                document.removeEventListener('keydown', escapeKeyHandler);
                escapeKeyHandler = null;
            }
        });
    }
    
    function openMenu() {
        if (isMenuOpen) return;
        
        document.body.style.overflow = 'hidden';
        
        scheduleRAF(() => {
            hamburger.classList.add('active');
            overlay.classList.add('active');
            
            scheduleRAF(() => {
                navMenu.classList.add('active');
                isMenuOpen = true;
                
                if (!escapeKeyHandler) {
                    escapeKeyHandler = function(e) {
                        if (e.key === 'Escape' && isMenuOpen) {
                            closeMenu();
                        }
                    };
                    document.addEventListener('keydown', escapeKeyHandler);
                }
            });
        });
    }
    
    function toggleMenu(e) {
        if (e) {
            e.stopPropagation();
        }
        if (isMenuOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    }
    
    hamburger.addEventListener('click', toggleMenu, { passive: true });
    overlay.addEventListener('click', closeMenu, { passive: true });
    
    navMenu.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (link && isMenuOpen) {
            closeMenu();
        }
    }, { passive: true });
    
    let navbarElement = null;
    const handleScroll = optimizedThrottle(() => {
        scheduleRAF(() => {
            if (!navbarElement) {
                navbarElement = getCachedElement('.navbar');
                if (!navbarElement) return;
            }
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 10) {
                navbarElement.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
            } else {
                navbarElement.style.boxShadow = 'none';
            }
        });
    }, 16);
    
    window.addEventListener('scroll', handleScroll, { passive: true });
    
    if ('IntersectionObserver' in window) {
        const observerKey = 'fadeObserver';
        let fadeObserver = observerCache.get(observerKey);
        
        if (!fadeObserver) {
            const observerOptions = {
                root: null,
                rootMargin: '100px',
                threshold: [0, 0.05, 0.1]
            };
            
            fadeObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        scheduleRAF(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        });
                        fadeObserver.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            observerCache.set(observerKey, fadeObserver);
        }
        
        const initLazyLoad = () => {
            const cards = document.querySelectorAll('.feature-card, .stat-card, .disease-card');
            if (cards.length === 0) return;
            
            cards.forEach(el => {
                if (!el.dataset.lazyInit) {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(20px)';
                    el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    el.style.willChange = 'opacity, transform';
                    el.dataset.lazyInit = 'true';
                    fadeObserver.observe(el);
                }
            });
        };
        
        if ('requestIdleCallback' in window) {
            requestIdleCallback(initLazyLoad, { timeout: 1000 });
        } else {
            setTimeout(initLazyLoad, 50);
        }
    }
    
    if ('requestIdleCallback' in window) {
        requestIdleCallback(() => {
            const links = document.querySelectorAll('a[href]');
            links.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    if (this.href && !this.dataset.prefetched) {
                        const linkElement = document.createElement('link');
                        linkElement.rel = 'prefetch';
                        linkElement.href = this.href;
                        document.head.appendChild(linkElement);
                        this.dataset.prefetched = 'true';
                    }
                }, { once: true, passive: true });
            });
        }, { timeout: 3000 });
    }
    });
})();

