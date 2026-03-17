const parents = document.querySelectorAll('.menu .has-submenu');

parents.forEach(parent => {
  const btn = parent.querySelector('a[data-target]');
  const submenu = parent.querySelector('.sub-menu');

  // Accessibility attributes
  btn.setAttribute('role', 'button');
  btn.setAttribute('aria-expanded', 'false');

  btn.addEventListener('click', function (e) {
    e.preventDefault();

    const isOpen = parent.classList.toggle('open');
    // toggle aria and aria-hidden for accessibility
    btn.setAttribute('aria-expanded', String(isOpen));
    if (submenu) submenu.setAttribute('aria-hidden', String(!isOpen));
  });
});


const menu = document.querySelector('#mobile-menu')
const menuLinks = document.querySelector('.navbar_menu')

menu.addEventListener('click', function () {
  menu.classList.toggle('is-active');
  menuLinks.classList.toggle('active');
}); t

// Toggle submenus
document.querySelectorAll('.has-submenu > a').forEach(menu => {
  menu.addEventListener('click', e => {
    e.preventDefault();
    const parent = menu.parentElement;
    parent.classList.toggle('open');
  });
});

