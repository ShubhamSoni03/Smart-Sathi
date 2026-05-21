/**
 * Futuristic AI Sidebar - JavaScript Interactions
 * Crop Guidance - Smart Farming Dashboard
 */

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
});

function initSidebar() {
    const sidebar = document.getElementById('ai-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburger = document.getElementById('sidebar-toggle');
    const navItems = document.querySelectorAll('.nav-item');
    
    if (!sidebar || !hamburger) return;

    // ── HAMBURGER MENU TOGGLE ──
    hamburger.addEventListener('click', () => {
        toggleSidebar();
    });

    // ── OVERLAY CLICK TO CLOSE ──
    overlay?.addEventListener('click', () => {
        closeSidebar();
    });

    // ── NAVIGATION ITEM CLICK ──
    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            // Don't close if clicking logout button
            if (e.target.closest('form')) return;
            
            // Update active state
            navItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            
            // Close sidebar on mobile
            if (window.innerWidth < 1024) {
                closeSidebar();
            }
        });
    });

    // ── KEYBOARD NAVIGATION ──
    document.addEventListener('keydown', (e) => {
        // Escape key to close sidebar
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
        }
        
        // Tab navigation for accessibility
        if (e.key === 'Tab') {
            handleTabNavigation(e);
        }
    });

    // ── WINDOW RESIZE HANDLER ──
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (window.innerWidth >= 1024) {
                // Auto-close sidebar on desktop when resizing from mobile
                closeSidebar();
            }
        }, 250);
    });

    // ── SET ACTIVE NAV ITEM BASED ON CURRENT ROUTE ──
    setActiveNavItem();
}

/**
 * Toggle sidebar visibility (open/close)
 */
function toggleSidebar() {
    const sidebar = document.getElementById('ai-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburger = document.getElementById('sidebar-toggle');
    
    if (sidebar.classList.contains('open')) {
        closeSidebar();
    } else {
        openSidebar();
    }
}

/**
 * Open sidebar
 */
function openSidebar() {
    const sidebar = document.getElementById('ai-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburger = document.getElementById('sidebar-toggle');
    
    sidebar.classList.add('open');
    overlay?.classList.add('visible');
    hamburger?.classList.add('active');
    hamburger?.setAttribute('aria-expanded', 'true');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    // Focus first nav item for accessibility
    const firstNavItem = sidebar.querySelector('.nav-item');
    if (firstNavItem) {
        setTimeout(() => firstNavItem.focus(), 100);
    }
}

/**
 * Close sidebar
 */
function closeSidebar() {
    const sidebar = document.getElementById('ai-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburger = document.getElementById('sidebar-toggle');
    
    sidebar.classList.remove('open');
    overlay?.classList.remove('visible');
    hamburger?.classList.remove('active');
    hamburger?.setAttribute('aria-expanded', 'false');
    
    // Restore body scroll
    document.body.style.overflow = '';
    
    // Return focus to hamburger
    hamburger?.focus();
}

/**
 * Handle tab navigation for accessibility
 */
function handleTabNavigation(e) {
    const sidebar = document.getElementById('ai-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    if (!sidebar.classList.contains('open')) return;
    
    const focusableElements = sidebar.querySelectorAll(
        'a, button, [tabindex]:not([tabindex="-1"])'
    );
    
    if (focusableElements.length === 0) return;
    
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    
    // Shift + Tab on first element - close sidebar
    if (e.shiftKey && document.activeElement === firstElement) {
        e.preventDefault();
        closeSidebar();
    }
    
    // Tab on last element - wrap or close
    if (!e.shiftKey && document.activeElement === lastElement) {
        e.preventDefault();
        closeSidebar();
    }
}

/**
 * Set active nav item based on current route
 */
function setActiveNavItem() {
    const navItems = document.querySelectorAll('.nav-item');
    const currentPath = window.location.pathname;
    
    navItems.forEach(item => {
        const href = item.getAttribute('href');
        
        // Check if current path matches the href
        if (href && currentPath.includes(href)) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });
}

/**
 * Update sidebar for mobile view
 */
function updateSidebarForMobile() {
    if (window.innerWidth < 1024) {
        const sidebar = document.getElementById('ai-sidebar');
        const hamburger = document.getElementById('sidebar-toggle');
        
        if (sidebar && hamburger) {
            hamburger.style.display = 'flex';
        }
    }
}

/**
 * Smooth scroll to nav item when sidebar is open
 */
function scrollToNavItem(navItem) {
    const sidebar = document.getElementById('ai-sidebar');
    const container = sidebar?.querySelector('.sidebar-container');
    
    if (container && navItem) {
        const navRect = navItem.getBoundingClientRect();
        const containerRect = container.getBoundingClientRect();
        
        if (navRect.top < containerRect.top || navRect.bottom > containerRect.bottom) {
            navItem.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
            });
        }
    }
}

/**
 * Add ripple effect on click
 */
function addRippleEffect(event) {
    const button = event.currentTarget;
    const ripple = document.createElement('span');
    
    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');
    
    button.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

/**
 * Add ripple effect to interactive elements
 */
function initRippleEffect() {
    const interactive = document.querySelectorAll(
        '.nav-item, .logo-link, .notification-btn, .profile-card, .profile-logout'
    );
    
    interactive.forEach(element => {
        element.addEventListener('click', addRippleEffect);
    });
}

/**
 * Monitor scrollbar for hiding on scroll
 */
function initScrollMonitor() {
    const sidebar = document.getElementById('ai-sidebar');
    const container = sidebar?.querySelector('.sidebar-container');
    
    if (!container) return;
    
    let scrollTimeout;
    container.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        container.classList.add('scrolling');
        
        scrollTimeout = setTimeout(() => {
            container.classList.remove('scrolling');
        }, 1500);
    });
}

/**
 * Announce navigation changes to screen readers
 */
function announceNavigation(label) {
    const announcement = document.createElement('div');
    announcement.setAttribute('role', 'status');
    announcement.setAttribute('aria-live', 'polite');
    announcement.setAttribute('aria-atomic', 'true');
    announcement.className = 'sr-only';
    announcement.textContent = `Navigated to ${label}`;
    
    document.body.appendChild(announcement);
    setTimeout(() => announcement.remove(), 1000);
}

/**
 * Initialize all features
 */
function initializeAllFeatures() {
    updateSidebarForMobile();
    initRippleEffect();
    initScrollMonitor();
}

// Initialize on load and window ready
initializeAllFeatures();

// Reinitialize on window resize
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(initializeAllFeatures, 250);
});

/**
 * Export functions for external use
 */
if (typeof window !== 'undefined') {
    window.sidebarAPI = {
        open: openSidebar,
        close: closeSidebar,
        toggle: toggleSidebar,
        setActive: setActiveNavItem,
    };
}

/**
 * Support for prefers-reduced-motion
 */
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.style.scrollBehavior = 'auto';
}

/**
 * Performance: Use Intersection Observer for lazy animation
 */
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px',
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

document.querySelectorAll('.nav-item, .logo-link, .profile-card').forEach(el => {
    observer.observe(el);
});