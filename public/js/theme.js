// KFHI-CMS Theme Switcher
(function() {
    function applyTheme() {
        var theme = localStorage.getItem('kfhi-theme');
        if (theme === 'dark') {
            document.documentElement.classList.add('dark-mode');
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark-mode');
            document.documentElement.setAttribute('data-theme', 'light');
        }
    }

    applyTheme();

    function updateToggleButtons() {
        var isDark = document.documentElement.classList.contains('dark-mode') || document.documentElement.getAttribute('data-theme') === 'dark';
        var buttons = document.querySelectorAll('.theme-toggle-btn');

        if (!buttons.length) {
            var button = document.createElement('button');
            button.id = 'global-theme-toggle';
            button.type = 'button';
            button.className = 'theme-toggle-btn';
            button.setAttribute('aria-label', 'Switch theme');
            button.innerHTML = '<span class="theme-toggle-icon" aria-hidden="true"></span><span class="theme-toggle-text"></span>';
            button.addEventListener('click', window.toggleDarkMode);
            document.body.appendChild(button);
            buttons = [button];
        }

        buttons.forEach(function(btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            var icon = btn.querySelector('.theme-toggle-icon');
            var text = btn.querySelector('.theme-toggle-text');
            if (icon) {
                icon.innerHTML = isDark ? '&#9728;' : '&#9790;';
            }
            if (text) {
                text.textContent = isDark ? 'Light' : 'Dark';
            }
        });
    }

    window.toggleDarkMode = function() {
        var currentIsDark = document.documentElement.classList.contains('dark-mode') || document.documentElement.getAttribute('data-theme') === 'dark';
        var newTheme = currentIsDark ? 'light' : 'dark';
        localStorage.setItem('kfhi-theme', newTheme);
        applyTheme();
        updateToggleButtons();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateToggleButtons);
    } else {
        updateToggleButtons();
    }
})();
