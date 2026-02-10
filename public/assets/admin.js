(() => {
  const sidebar = document.querySelector('[data-admin-sidebar]');
  document.querySelector('[data-admin-sidebar-toggle]')?.addEventListener('click', () => {
    sidebar?.classList.toggle('is-open');
  });

  const groups = [...document.querySelectorAll('[data-admin-group]')];
  groups.forEach((group) => {
    const button = group.querySelector('[data-admin-group-toggle]');
    const panel = group.querySelector('[data-admin-group-panel]');
    panel?.classList.remove('open');

    button?.addEventListener('click', () => {
      groups.forEach((other) => {
        if (other === group) return;
        other.querySelector('[data-admin-group-panel]')?.classList.remove('open');
      });
      panel?.classList.toggle('open');
    });
  });
})();
