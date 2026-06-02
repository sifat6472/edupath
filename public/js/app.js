/**
 * EduPath - Client-side interactions
 */

(function () {
    'use strict';

    // === Mobile menu toggle ===
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navMenu = document.querySelector('.navbar-nav');
    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('mobile-open');
        });
    }

    // === Notification panel toggle ===
    const notifBell = document.querySelector('.notif-bell');
    const notifPanel = document.querySelector('.notif-panel');
    if (notifBell && notifPanel) {
        notifBell.addEventListener('click', (e) => {
            e.stopPropagation();
            notifPanel.classList.toggle('show');
        });
        document.addEventListener('click', (e) => {
            if (!notifPanel.contains(e.target) && !notifBell.contains(e.target)) {
                notifPanel.classList.remove('show');
            }
        });
    }

    // === Mark individual notification as read on click ===
    document.querySelectorAll('.notif-item').forEach(item => {
        item.addEventListener('click', async () => {
            const id = item.dataset.id;
            const link = item.dataset.link;
            if (id && item.classList.contains('unread')) {
                const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                try {
                    await fetch(`/notifications/${id}/read`, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-Token': token,
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `_csrf_token=${encodeURIComponent(token)}`,
                    });
                    item.classList.remove('unread');
                    // Decrement badge
                    const badge = document.querySelector('.notif-badge');
                    if (badge) {
                        const n = parseInt(badge.textContent, 10) - 1;
                        if (n <= 0) badge.remove();
                        else badge.textContent = n;
                    }
                } catch (e) {}
            }
            if (link) window.location.href = link;
        });
    });

    // === Success popup (iOS-inspired with shake) ===
    window.showSuccessPopup = function (title, message) {
        const overlay = document.getElementById('success-popup');
        if (!overlay) return;
        if (title) overlay.querySelector('.success-title').textContent = title;
        if (message) overlay.querySelector('.success-msg').textContent = message;
        overlay.classList.add('show');
        // Optional: subtle haptic-like feedback
        if (navigator.vibrate) navigator.vibrate(30);
    };

    window.hideSuccessPopup = function () {
        const overlay = document.getElementById('success-popup');
        if (overlay) overlay.classList.remove('show');
    };

    // Auto-show if flag set
    if (window.__showSuccessPopup) {
        setTimeout(() => showSuccessPopup(), 200);
    }

    // === Animate progress bars ===
    document.querySelectorAll('.progress-fill').forEach(el => {
        const target = el.dataset.progress || '0';
        el.style.width = '0%';
        setTimeout(() => { el.style.width = target + '%'; }, 100);
    });

    // === Save / unsave toggles ===
    document.querySelectorAll('.save-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const url = btn.dataset.url;
            const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `_csrf_token=${encodeURIComponent(token)}`,
                });
                const data = await res.json();
                btn.classList.toggle('active', !!data.saved);
                btn.innerHTML = data.saved ? '★ Saved' : '☆ Save';
            } catch (e) {
                console.error(e);
            }
        });
    });

    // === Smooth scroll ===
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // === Subtle fade-in on scroll for cards ===
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.feature-card, .list-card, .prof-card, .step').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    }

    // === Confirm logout ===
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // === File upload preview ===
document.querySelectorAll('.upload-input').forEach(input => {
    input.addEventListener('change', (e) => {
        const list = input.closest('.upload-area').querySelector('.upload-list');
        list.innerHTML = '';
        Array.from(e.target.files).forEach((file, idx) => {
            const sizeKB = (file.size / 1024).toFixed(1);
            const item = document.createElement('div');
            item.className = 'upload-item';
            item.innerHTML = `
                <span>📄 ${file.name}</span>
                <span class="file-size">${sizeKB} KB</span>
            `;
            list.appendChild(item);
        });
    });
});
// === User dropdown menu ===
    const userMenu = document.querySelector('.user-menu');
    if (userMenu) {
        const trigger = userMenu.querySelector('.user-menu-trigger');
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            userMenu.classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
            if (!userMenu.contains(e.target)) {
                userMenu.classList.remove('open');
            }
        });
        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') userMenu.classList.remove('open');
        });
    }
    // === Search autocomplete ===
    document.querySelectorAll('[data-autocomplete]').forEach(input => {
        const type = input.dataset.autocomplete;
        const dropdown = input.parentElement.querySelector('.autocomplete-dropdown');
        let debounceTimer = null;

        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const q = input.value.trim();
            if (q.length < 2) {
                dropdown.classList.remove('show');
                return;
            }
            debounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`/api/search?q=${encodeURIComponent(q)}&type=${type}`);
                    const data = await res.json();
                    if (data.results.length === 0) {
                        dropdown.innerHTML = '<div class="autocomplete-empty">No matches found</div>';
                    } else {
                        dropdown.innerHTML = data.results.map(r => `
                            <a class="autocomplete-item" href="${r.url}">
                                <div class="autocomplete-item-title">${escapeHtml(r.title)}</div>
                                <div class="autocomplete-item-sub">${escapeHtml(r.subtitle)}</div>
                            </a>
                        `).join('');
                    }
                    dropdown.classList.add('show');
                } catch (err) {
                    console.error('Autocomplete error:', err);
                }
            }, 200);
        });

        input.addEventListener('blur', () => {
            setTimeout(() => dropdown.classList.remove('show'), 200);
        });

        input.addEventListener('focus', () => {
            if (input.value.trim().length >= 2 && dropdown.children.length) {
                dropdown.classList.add('show');
            }
        });
    });

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }
})();
