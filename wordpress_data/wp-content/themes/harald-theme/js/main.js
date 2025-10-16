const menuToggle = document.querySelector('.menu-toggle');
const mainNavigation = document.querySelector('.main-navigation');

menuToggle.addEventListener('click', () => {
    mainNavigation.classList.toggle('toggled');
});
