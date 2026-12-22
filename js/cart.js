/**
 * GLOW BEAUTY - Global & Cart JavaScript
 * Handles mobile navigation toggle and delete confirmations.
 */

document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.getElementById('navLinks');

    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });
    }

    // Confirm before deleting items in cart or admin panel
    const confirmForms = document.querySelectorAll('.confirm-delete');
    confirmForms.forEach(function (el) {
        el.addEventListener('click', function (e) {
            const msg = el.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });
});
