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
