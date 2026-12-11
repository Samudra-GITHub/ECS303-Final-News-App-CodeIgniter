/**
 * The Meridian — Editorial Frontend Enhancements
 * Clean, lightweight, modular JavaScript for progressive enhancements.
 */
document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // 1. Keyboard shortcut: '/' focuses the search field if not already in an input
    const searchInput = document.querySelector('input[name="q"]');
    if (searchInput) {
        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    }

    // 2. Reading progress indicator on article detail pages
    const articleBody = document.querySelector('.article-body');
    const progressBar = document.getElementById('reading-progress');
    if (articleBody && progressBar) {
        window.addEventListener('scroll', () => {
            const rect = articleBody.getBoundingClientRect();
            const totalHeight = articleBody.offsetHeight;
            const scrolled = Math.max(0, -rect.top);
            const percentage = Math.min(100, Math.round((scrolled / (totalHeight - window.innerHeight / 2)) * 100));
            progressBar.style.width = percentage + '%';
        }, { passive: true });
    }

    // 3. Smooth ticker pause on touch/mouse
    const tickerTrack = document.querySelector('.ticker-track');
    const tickerMove = document.querySelector('.ticker-move');
    if (tickerTrack && tickerMove) {
        tickerTrack.addEventListener('mouseenter', () => {
            tickerMove.style.animationPlayState = 'paused';
        });
        tickerTrack.addEventListener('mouseleave', () => {
            tickerMove.style.animationPlayState = 'running';
        });
    }
});

