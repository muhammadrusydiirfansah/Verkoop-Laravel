function initHeaderScroll() {
    const header = document.querySelector('.main-header');

    if (!header) return;

    function handleScroll() {
        header.classList.toggle('scrolled', window.scrollY > 50);
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll();
}

function initMobileNavigation() {
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.querySelector('.main-nav');

    if (!toggle || !navigation) return;

    const setMenuOpen = (isOpen) => {
        navigation.classList.toggle('open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.querySelector('i').className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
    };

    toggle.addEventListener('click', () => {
        setMenuOpen(!navigation.classList.contains('open'));
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) setMenuOpen(false);
    });
}

initHeaderScroll();
initMobileNavigation();
initHeroCarousel();

AOS.init({
    duration: 800,
    once: false,
    offset: 100
});

AOS.refreshHard();

const sectionId = window.location.hash.slice(1);
const section = document.getElementById(sectionId);

if (section) {
    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
