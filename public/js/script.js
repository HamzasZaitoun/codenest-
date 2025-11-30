document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const html = document.documentElement;
    const darkModeKey = 'theme'; // موحد
    const switchInput = document.getElementById('darkModeSwitch');
    const toggleBtn = document.getElementById('darkModeToggle');
    const icon = toggleBtn ? toggleBtn.querySelector('i') : null;
    const navbar = document.querySelector('.sticky-navbar');
    const scrollThreshold = 50;

    // === 1. تطبيق الـ Dark Mode (افتراضي: dark) ===
    const savedTheme = localStorage.getItem(darkModeKey);
    const isDark = savedTheme === null ? true : savedTheme === 'dark'; // افتراضي dark

    if (isDark) {
        html.classList.add('dark');
        body.classList.add('dark');
        if (switchInput) switchInput.checked = true;
        if (icon) icon.classList.replace('bi-moon', 'bi-sun');
    } else {
        html.classList.remove('dark');
        body.classList.remove('dark');
        if (icon) icon.classList.replace('bi-sun', 'bi-moon');
    }

    // === 2. تبديل الوضع عبر الـ Switch ===
    if (switchInput) {
        switchInput.addEventListener('change', function () {
            const willBeDark = this.checked;
            toggleDarkMode(willBeDark);
        });
    }

    // === 3. تبديل الوضع عبر الزر ===
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const willBeDark = !html.classList.contains('dark');
            toggleDarkMode(willBeDark);
            if (switchInput) switchInput.checked = willBeDark;
        });
    }

    // دالة توحيد التبديل
    function toggleDarkMode(isDark) {
        if (isDark) {
            html.classList.add('dark');
            body.classList.add('dark');
            localStorage.setItem(darkModeKey, 'dark');
            if (icon) icon.classList.replace('bi-moon', 'bi-sun');
        } else {
            html.classList.remove('dark');
            body.classList.remove('dark');
            localStorage.setItem(darkModeKey, 'light');
            if (icon) icon.classList.replace('bi-sun', 'bi-moon');
        }
        updateDropdowns();
    }

    // === 4. تحديث الـ dropdowns عند فتحها ===
    function updateDropdowns() {
        document.querySelectorAll('.dropdown-toggle').forEach(btn => {
            const menu = btn.nextElementSibling;
            if (!menu) return;
            if (html.classList.contains('dark')) {
                menu.classList.add('dark-dropdown');
            } else {
                menu.classList.remove('dark-dropdown');
            }
        });
    }

    // استدعاء عند التحميل
    updateDropdowns();

    // تحديث عند الضغط على dropdown
    document.querySelectorAll('.dropdown-toggle').forEach(btn => {
        btn.addEventListener('click', updateDropdowns);
    });

    // === 5. Navbar Scroll Effect ===
    if (navbar) {
        const handleScroll = () => {
            navbar.classList.toggle('scrolled', window.scrollY > scrollThreshold);
        };
        window.addEventListener('scroll', handleScroll);
        handleScroll();
    }

    // === 6. Scroll Reveal (موحد لكل العناصر) ===
    const revealElements = document.querySelectorAll('.scroll-reveal, hr.fade-in');
    const revealPoint = 150;

    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        revealElements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;
            if (elementTop < windowHeight - revealPoint && !el.classList.contains('active')) {
                el.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();

    // === 7. Active Nav Link Highlight ===
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    const highlightMenu = () => {
        let scrollPos = window.scrollY + 100;
        let current = '';

        sections.forEach(section => {
            if (scrollPos >= section.offsetTop) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('text-primary', 'fw-bold');
            if (link.getAttribute('href').includes(`#${current}`)) {
                link.classList.add('text-primary', 'fw-bold');
            }
        });
    };

    window.addEventListener('scroll', highlightMenu);
    highlightMenu();
});
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.free-card');
    
    cards.forEach(card => {
        const isDarkMode = document.documentElement.getAttribute('data-theme') === 'dark' ||
                          window.matchMedia('(prefers-color-scheme: dark)').matches;

        // تطبيق الخلفية حسب الثيم
        const bg = isDarkMode ? card.getAttribute('data-bg-dark') : card.getAttribute('data-bg-light');
        if (bg) card.style.backgroundImage = `url(${bg})`;
        
        document.addEventListener('themeChanged', () => {
            const newBg = document.documentElement.getAttribute('data-theme') === 'dark'
                ? card.getAttribute('data-bg-dark')
                : card.getAttribute('data-bg-light');
            card.style.backgroundImage = `url(${newBg})`;
        });
    });
});
document.addEventListener("DOMContentLoaded", function() {
    const code = `const codeNestTeam = () => {
return innovation + quality;
};`;
    const el = document.getElementById("typewriter");
    let index = 0;

    function type() {
        if(index < code.length){
            el.textContent += code.charAt(index);
            index++;
            setTimeout(type, 60);
        }
    }
    type();
});