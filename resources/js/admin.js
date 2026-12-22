(() => {
  const sessionKey = 'scanserve.mock.admin.session';
  const accountKey = 'scanserve.mock.admin.account';

  let session;

  try {
    session = JSON.parse(localStorage.getItem(sessionKey) || 'null');
  } catch {
    session = null;
  }

  if (!session?.email) {
    window.location.replace('/login');
    return;
  }

  let account;

  try {
    account = JSON.parse(localStorage.getItem(accountKey) || 'null');
  } catch {
    account = null;
  }

  const name = session.name || 'Administrator';
  const firstName = name.trim().split(/\s+/)[0] || 'Administrator';
  const email = account?.email || session.email;
  const shell = document.querySelector('#admin-shell');

  document.querySelector('#admin-name').textContent = name;
  document.querySelector('#profile-name').textContent = name;
  document.querySelector('#admin-avatar').textContent = firstName.charAt(0).toUpperCase();
  document.querySelector('#profile-avatar').textContent = firstName.charAt(0).toUpperCase();
  document.querySelector('#profile-email').textContent = email;
  document.querySelector('#greeting').textContent = 'Good ' +
    (new Date().getHours() < 12 ? 'morning' : new Date().getHours() < 17 ? 'afternoon' : 'evening') +
    ', ' + firstName;
  document.querySelector('#today').textContent = new Intl.DateTimeFormat(undefined, {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  }).format(new Date());

  const collapseButton = document.querySelector('#sidebar-collapse');

  collapseButton.addEventListener('click', () => {
    const isCollapsed = shell.classList.toggle('collapsed');
    const label = isCollapsed ? 'Expand sidebar' : 'Collapse sidebar';

    collapseButton.setAttribute('aria-label', label);
    collapseButton.setAttribute('title', label);
  });

  document.querySelector('#menu-open').addEventListener('click', () => {
    shell.classList.add('drawer-open');
  });

  document.querySelector('#drawer-close').addEventListener('click', () => {
    shell.classList.remove('drawer-open');
  });

  const popovers = [...document.querySelectorAll('.popover')];
  const dropdowns = [
    ['profile-toggle', 'profile-pop'],
    ['notifications-toggle', 'notifications-pop']
  ];

  dropdowns.forEach(([buttonId, popoverId]) => {
    const button = document.getElementById(buttonId);
    const popover = document.getElementById(popoverId);

    button.addEventListener('click', () => {
      const shouldOpen = popover.hidden;

      popovers.forEach((item) => {
        item.hidden = true;
      });

      dropdowns.forEach(([otherButtonId]) => {
        document.getElementById(otherButtonId).setAttribute('aria-expanded', 'false');
      });

      popover.hidden = !shouldOpen;
      button.setAttribute('aria-expanded', String(shouldOpen));
    });
  });

  const closePopovers = () => {
    popovers.forEach((popover) => {
      popover.hidden = true;
    });

    dropdowns.forEach(([buttonId]) => {
      document.getElementById(buttonId).setAttribute('aria-expanded', 'false');
    });
  };

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.pop-wrap')) {
      closePopovers();
    }

    if (event.target.closest('.side-nav a')) {
      shell.classList.remove('drawer-open');
    }
  });

  const logout = (event) => {
    event.preventDefault();
    localStorage.removeItem(sessionKey);
    window.location.assign('/login');
  };

  document.querySelectorAll('[data-logout]').forEach((control) => {
    control.addEventListener('click', logout);
  });

  const searchInput = document.querySelector('#admin-search');
  const searchEmpty = document.querySelector('#admin-search-empty');
  const navLinks = [...document.querySelectorAll('.side-nav a:not([data-logout])')];
  const stats = [...document.querySelectorAll('.stat')];
  const panels = [...document.querySelectorAll('.dash-panel')];
  const rows = [...document.querySelectorAll('.transactions tbody tr')];
  const tableBody = document.querySelector('.transactions tbody');
  const emptyRow = document.createElement('tr');

  emptyRow.className = 'search-empty-row';
  emptyRow.hidden = true;
  emptyRow.innerHTML = '<td colspan="5">No transactions match your search.</td>';
  tableBody.append(emptyRow);

  const matches = (element, query) => element.textContent.toLocaleLowerCase().includes(query);

  const runSearch = () => {
    const query = searchInput.value.trim().toLocaleLowerCase();

    navLinks.forEach((link) => {
      link.hidden = Boolean(query) && !matches(link, query);
    });

    stats.forEach((stat) => {
      stat.hidden = Boolean(query) && !matches(stat, query);
    });

    let visibleRows = 0;

    rows.forEach((row) => {
      row.hidden = Boolean(query) && !matches(row, query);

      if (!row.hidden) {
        visibleRows += 1;
      }
    });

    emptyRow.hidden = !query || visibleRows > 0;
    tableBody.closest('.transactions').hidden = Boolean(query) && visibleRows === 0;

    const contentPanels = panels.filter((panel) => !panel.classList.contains('transactions'));

    contentPanels.forEach((panel) => {
      panel.hidden = Boolean(query) && !matches(panel, query);
    });

    const hasResults = navLinks.some((link) => !link.hidden) ||
      stats.some((stat) => !stat.hidden) ||
      contentPanels.some((panel) => !panel.hidden) ||
      visibleRows > 0;

    searchEmpty.hidden = !query || hasResults;
  };

  searchInput.addEventListener('input', runSearch);

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      searchInput.focus();
      searchInput.select();
    }

    if (event.key === 'Escape') {
      closePopovers();
      shell.classList.remove('drawer-open');

      if (document.activeElement === searchInput && searchInput.value) {
        searchInput.value = '';
        runSearch();
      } else {
        searchInput.blur();
      }
    }
  });
})();