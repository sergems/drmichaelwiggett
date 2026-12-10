(() => {
  const menuToggle = document.querySelector('.menu-toggle');
  const navigation = document.querySelector('#site-navigation');

  if (menuToggle && navigation) {
    menuToggle.addEventListener('click', () => {
      const open = navigation.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(open));
    });

    navigation.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navigation.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
})();
