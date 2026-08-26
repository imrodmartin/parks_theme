/**
 * @file
 * Parks Theme behaviors. The narrow-viewport primary menu toggle is the only
 * thing here - every component in components/ is CSS-only by design.
 */
((Drupal, once) => {
  Drupal.behaviors.parksNavToggle = {
    attach(context) {
      once('parks-nav-toggle', '[data-parks-nav-toggle]', context).forEach((button) => {
        const nav = button.closest('.parks-nav');

        if (!nav) {
          return;
        }

        button.addEventListener('click', () => {
          const open = nav.classList.toggle('is-open');
          button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
      });
    },
  };
})(Drupal, once);
