// Dark Mode Management
function initDarkMode() {
    const html = document.documentElement;
    const btn = document.getElementById('dark-mode-toggle');
    const isDark = localStorage.getItem('darkMode') === 'true' || 
                   (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);

    if (isDark) {
        html.classList.add('dark');
    } else {
        html.classList.remove('dark');
    }
    
    if (btn) {
        updateDarkModeIcon(isDark);
        btn.addEventListener('click', () => {
            const willBeDark = !html.classList.contains('dark');
            html.classList.toggle('dark');
            localStorage.setItem('darkMode', willBeDark);
            updateDarkModeIcon(willBeDark);
        });
    }
}

function updateDarkModeIcon(isDark) {
    const icon = document.getElementById('dark-mode-icon');
    if (!icon) return;
    if (isDark) {
        // Sun icon for dark mode (click to switch to light)
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />';
    } else {
        // Moon icon for light mode (click to switch to dark)
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />';
    }
}

// Sidebar Management
function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileOverlay = document.getElementById('mobile-overlay');
    const mainContent = document.getElementById('main-content');
    
    // Desktop toggle
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed && window.innerWidth >= 1024) {
        sidebar.classList.add('w-[72px]');
        sidebar.classList.remove('w-72');
        mainContent.classList.add('lg:pl-[72px]');
        mainContent.classList.remove('lg:pl-72');
        document.querySelectorAll('.sidebar-text').forEach(el => el.classList.add('opacity-0', 'hidden'));
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const willCollapse = sidebar.classList.contains('w-72');
            
            if (willCollapse) {
                sidebar.classList.replace('w-72', 'w-[72px]');
                mainContent.classList.replace('lg:pl-72', 'lg:pl-[72px]');
                document.querySelectorAll('.sidebar-text').forEach(el => el.classList.add('opacity-0', 'hidden'));
                toggleBtn.style.transform = 'rotate(180deg)';
            } else {
                sidebar.classList.replace('w-[72px]', 'w-72');
                mainContent.classList.replace('lg:pl-[72px]', 'lg:pl-72');
                document.querySelectorAll('.sidebar-text').forEach(el => {
                    el.classList.remove('hidden');
                    setTimeout(() => el.classList.remove('opacity-0'), 50);
                });
                toggleBtn.style.transform = 'rotate(0deg)';
            }
            
            localStorage.setItem('sidebarCollapsed', willCollapse);
            setTimeout(() => window.dispatchEvent(new Event('resize')), 300);
        });
    }

    // Mobile toggle
    if (mobileBtn && sidebar && mobileOverlay) {
        mobileBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            mobileOverlay.classList.toggle('hidden');
        });
        
        mobileOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.add('hidden');
        });
    }
}

window.addEventListener('load', () => {
    initDarkMode();
    initSidebar();
});
