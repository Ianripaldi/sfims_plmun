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

// Category stock bar chart
new Chart(document.getElementById('categoryStockChart'), {
  type: 'bar',
  data: {
    labels: ['Supplies', 'Facilities'],
    datasets: [{
      label: 'Stock Qty',
      data: [<?= $supplyTotal ?>, <?= $facilityTotal ?>],
      backgroundColor: ['#0d6efd', '#6f42c1']
    }]
  }
});

// Department stock pie chart
new Chart(document.getElementById('deptStockChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($departments) ?>,
    datasets: [{
      data: <?= json_encode($deptTotals) ?>,
      backgroundColor: ['#0d6efd', '#198754', '#dc3545', '#fd7e14']
    }]
  }
});
