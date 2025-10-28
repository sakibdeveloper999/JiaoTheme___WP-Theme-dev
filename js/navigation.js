// Navigation JS for theme (expand/collapse menu, etc.)
(function() {
    var nav = document.getElementById('site-navigation');
    if (!nav) return;
    var button = nav.querySelector('.menu-toggle');
    var menu = nav.querySelector('ul');
    if (!button || !menu) return;
    button.addEventListener('click', function() {
        nav.classList.toggle('toggled');
    });
})();
