(function () {
    'use strict';

    const STORAGE_KEY = 'studybridge-theme';

    function preferredTheme() {
        const savedTheme = localStorage.getItem(STORAGE_KEY);
        if (savedTheme === 'dark' || savedTheme === 'light') {
            return savedTheme;
        }

        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        document.documentElement.dataset.theme = theme;
        localStorage.setItem(STORAGE_KEY, theme);

        const button = document.querySelector('.theme-toggle');
        if (!button) {
            return;
        }

        const isDark = theme === 'dark';
        button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        button.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        button.innerHTML = '<i class="bi ' + (isDark ? 'bi-sun' : 'bi-moon-stars') + '" aria-hidden="true"></i>';
    }

    applyTheme(preferredTheme());

    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.theme-toggle')) {
            return;
        }

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'theme-toggle';
        button.addEventListener('click', function () {
            const currentTheme = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
        document.body.appendChild(button);
        applyTheme(document.documentElement.dataset.theme || preferredTheme());
    });
}());
