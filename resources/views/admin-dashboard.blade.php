<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>
      Admin Dashboard
    </title>
    <!--Favicon-->
    <link rel="icon" href="{{ url('/assets/scanserve-logo.png') }}" type="image/png">

    <!--Google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <!--CSS link-->
    <link rel="stylesheet" href="{{ url('/assets/admin.css') }}">
  </head>
  <body class="dashboard-page">
    <div class="admin-shell" id="admin-shell">
      <button class="drawer-scrim" id="drawer-close" aria-label="Close navigation">
      </button>
      <aside class="admin-sidebar">
        <a class="admin-brand" href="/admin/dashboard">
          <svg class="admin-brand-mark" viewBox="0 0 48 48" aria-hidden="true">
            <path d="M17 4H11a7 7 0 0 0-7 7v6M31 4h6a7 7 0 0 1 7 7v6M4 31v6a7 7 0 0 0 7 7h6M44 31v6a7 7 0 0 1-7 7h-6"/>
            <path class="green-stroke" d="M10 29h28l-3 7H13l-3-7ZM16 25c1-6 5-10 11-10 4 0 7 2 9 5M27 10v5M29 23l4 4 9-10"/>
          </svg>
          <span class="admin-brand-wordmark">Scan<strong>Serve</strong><small>CANTEEN &amp; CATERING PLATFORM</small></span>

        </a>
        <p class="side-label">
          WORKSPACE
        </p>
        <button
          class="sidebar-collapse"
          id="sidebar-collapse"
          type="button"
          aria-label="Collapse sidebar"
          title="Collapse sidebar"
        >
          <span class="material-symbols-rounded" aria-hidden="true">chevron_left</span>
        </button>
        <nav class="side-nav">
          <a class="active" href="/admin/dashboard">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">space_dashboard</span>
            <span class="side-link-label">Dashboard</span>
          </a>
          <a href="/admin/employees">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">group</span>
            <span class="side-link-label">Employees</span>
          </a>
          <a href="/admin/cards">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">badge</span>
            <span class="side-link-label">Card Management</span>
          </a>
          <a href="/admin/departments">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">domain</span>
            <span class="side-link-label">Departments</span>
          </a>
          <a href="/admin/meals">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">restaurant_menu</span>
            <span class="side-link-label">Meal Management</span>
          </a>
          <a href="/admin/transactions">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">receipt_long</span>
            <span class="side-link-label">Transactions</span>
          </a>
          <a href="/admin/live-monitor">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">monitoring</span>
            <span class="side-link-label">Live Monitor</span>
          </a>
          <a href="/admin/reports">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">bar_chart_4_bars</span>
            <span class="side-link-label">Reports</span>
          </a>
          <a href="/admin/settings">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">settings</span>
            <span class="side-link-label">Settings</span>
          </a>
          <a class="logout-button" data-logout href="/login">
            <span class="material-symbols-rounded side-icon" aria-hidden="true">logout</span>
            <span class="side-link-label">Log out</span>
          </a>
        </nav>

      </aside>
      <main class="admin-main">
        <header class="admin-top">
          <button id="menu-open" class="menu-button" aria-label="Open navigation">
            <span class="material-symbols-rounded" aria-hidden="true">menu</span>
          </button>
          <div class="crumb">
            Workspace
            <span>
              /
            </span>
            <b>
              Dashboard
            </b>
          </div>
          <div class="top-actions">
            <label class="admin-search">
              <span class="material-symbols-rounded search-icon" aria-hidden="true">search</span>
              <input id="admin-search" type="search" placeholder="Search anything..." aria-label="Search dashboard">
              <kbd class="search-shortcut" aria-hidden="true">Ctrl K</kbd>
            </label>
            <div class="pop-wrap">
              <button class="round-button" id="notifications-toggle" type="button" aria-label="Notifications" aria-expanded="false" aria-controls="notifications-pop">
                <span class="material-symbols-rounded" aria-hidden="true">notifications</span>
                <span class="notification-dot" aria-hidden="true"></span>
              </button>
              <div class="popover notifications-pop" id="notifications-pop" hidden>
                <div class="popover-heading">
                  <div>
                    <b>Notifications</b>
                    <small>Recent cafeteria activity</small>
                  </div>
                  <span class="notification-count">2 new</span>
                </div>
                <a class="notification-item" href="/admin/transactions">
                  <span class="notification-icon material-symbols-rounded" aria-hidden="true">task_alt</span>
                  <span>
                    <b>Meal redemptions approved</b>
                    <small>Three employees were served during lunch.</small>
                    <small class="notification-time">A few minutes ago</small>
                  </span>
                </a>
                <a class="notification-item" href="/admin/live-monitor">
                  <span class="notification-icon material-symbols-rounded" aria-hidden="true">restaurant</span>
                  <span>
                    <b>Lunch service is live</b>
                    <small>Serving period ends at 2:00 pm.</small>
                    <small class="notification-time">Today, 12:00 pm</small>
                  </span>
                </a>
              </div>
            </div>
            <div class="pop-wrap">
              <button class="admin-profile" id="profile-toggle" type="button" aria-expanded="false" aria-controls="profile-pop">
                <i id="admin-avatar" aria-hidden="true">A</i>
                <span>
                  <b id="admin-name">Administrator</b>
                  <small>Administrator</small>
                </span>
                <span class="material-symbols-rounded profile-chevron" aria-hidden="true">expand_more</span>
              </button>
              <div class="popover profile-pop" id="profile-pop" hidden>
                <div class="profile-pop-heading">
                  <i id="profile-avatar" aria-hidden="true">A</i>
                  <span><b id="profile-name">Administrator</b><small>Administrator</small></span>
                </div>
                <p class="profile-email" id="profile-email"></p>
                <a href="/admin/settings"><span class="material-symbols-rounded" aria-hidden="true">person</span>My Profile</a>
                <a href="/admin/settings"><span class="material-symbols-rounded" aria-hidden="true">settings</span>Account Settings</a>
                <button data-logout type="button"><span class="material-symbols-rounded" aria-hidden="true">logout</span>Log out</button>
              </div>
            </div>
          </div>
        </header>
        <div class="search-empty" id="admin-search-empty" role="status" hidden>
          <span class="material-symbols-rounded" aria-hidden="true">search_off</span>
          <span>No dashboard results match your search.</span>
        </div>
        <div class="dashboard-content">
          <section class="welcome">
            <div>
              <p class="eyebrow">
                TODAY’S SERVICE
              </p>
              <h1 id="greeting">
                Good morning, Administrator
              </h1>
              <p>
                Here’s what’s happening in your cafeteria today.
              </p>
            </div>
            <time id="today">
            </time>
          </section>
          <section class="stat-grid">
            <article class="stat">
              <small>
                TOTAL MEALS SERVED
              </small>
              <b>
                1,284
              </b>
              <p>
                <em>
                  +8.2%
                </em>
                from yesterday
              </p>
            </article>
            <article class="stat">
              <small>
                BREAKFAST
              </small>
              <b>
                386
              </b>
              <p>
                Morning service completed
              </p>
            </article>
            <article class="stat">
              <small>
                LUNCH
              </small>
              <b>
                898
              </b>
              <p>
                Across today’s lunch period
              </p>
            </article>
            <article class="stat">
              <small>
                ACTIVE EMPLOYEES
              </small>
              <b>
                642
              </b>
              <p>
                Eligible for today’s service
              </p>
            </article>
          </section>
          <section class="dash-grid">
            <article class="dash-panel consumption">
              <header>
                <div>
                  <small>
                    SERVICE PERFORMANCE
                  </small>
                  <h2>
                    Meal consumption
                  </h2>
                </div>
                <span class="select-chip">
                  Today⌄
                </span>
              </header>
              <div class="totals">
                <span>
                  Total meals served
                  <b>
                    1,284
                  </b>
                </span>
                <span>
                  <i class="dot breakfast-dot">
                  </i>
                  Breakfast
                  <b>
                    386
                  </b>
                </span>
                <span>
                  <i class="dot lunch-dot">
                  </i>
                  Lunch
                  <b>
                    898
                  </b>
                </span>
              </div>
              <div class="chart">
                <div class="chart-labels">
                  <span>
                    400
                  </span>
                  <span>
                    300
                  </span>
                  <span>
                    200
                  </span>
                  <span>
                    100
                  </span>
                  <span>
                    0
                  </span>
                </div>
                <svg viewBox="0 0 620 180" preserveAspectRatio="none" role="img" aria-label="Demonstration meal consumption chart">
                  <path d="M0 145 C40 138 48 120 90 126 S145 145 182 112 S235 110 268 88 S310 112 350 88 S405 63 440 75 S495 48 530 55 S580 30 620 20 L620 180 L0 180Z" fill="#229b601c"/>
                  <path d="M0 145 C40 138 48 120 90 126 S145 145 182 112 S235 110 268 88 S310 112 350 88 S405 63 440 75 S495 48 530 55 S580 30 620 20" fill="none" stroke="#229b60" stroke-width="3"/>
                </svg>
                <div class="chart-hours">
                  <span>
                    07:00
                  </span>
                  <span>
                    09:00
                  </span>
                  <span>
                    11:00
                  </span>
                  <span>
                    13:00
                  </span>
                  <span>
                    15:00
                  </span>
                </div>
              </div>
            </article>
            <article class="dash-panel distribution">
              <header>
                <div>
                  <small>
                    WHAT’S ON THE MENU
                  </small>
                  <h2>
                    Meal distribution
                  </h2>
                </div>
              </header>
              <p class="distribution-total">
                <b>
                  898
                </b>
                lunch selections
              </p>
              <div class="dish">
                <span>
                  Beef
                </span>
                <b>
                  328
                </b>
                <i>
                  <span style="width:76%">
                  </span>
                </i>
              </div>
              <div class="dish">
                <span>
                  Chicken
                </span>
                <b>
                  276
                </b>
                <i>
                  <span style="width:64%">
                  </span>
                </i>
              </div>
              <div class="dish">
                <span>
                  Vegetarian
                </span>
                <b>
                  194
                </b>
                <i>
                  <span style="width:48%">
                  </span>
                </i>
              </div>
              <div class="dish">
                <span>
                  Other
                </span>
                <b>
                  100
                </b>
                <i>
                  <span style="width:28%">
                  </span>
                </i>
              </div>
            </article>
          </section>
          <section class="dash-grid lower-grid">
            <article class="dash-panel transactions">
              <header>
                <div>
                  <small>
                    LATEST ACTIVITY
                  </small>
                  <h2>
                    Recent transactions
                  </h2>
                </div>
                <a href="/admin/transactions">
                  View all ↗
                </a>
              </header>
              <div class="table-scroll">
                <table>
                  <thead>
                    <tr>
                      <th>
                        EMPLOYEE
                      </th>
                      <th>
                        DEPARTMENT
                      </th>
                      <th>
                        MEAL &amp; DISH
                      </th>
                      <th>
                        TIME
                      </th>
                      <th>
                        STATUS
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <b>
                          James Moyo
                        </b>
                        <small>
                          EMP-2048
                        </small>
                      </td>
                      <td>
                        Finance
                      </td>
                      <td>
                        Lunch
                        <small>
                          Signature roast beef
                        </small>
                      </td>
                      <td>
                        12:42 pm
                      </td>
                      <td>
                        <label class="status">
                          Approved
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <b>
                          Keitumetse T.
                        </b>
                        <small>
                          EMP-1832
                        </small>
                      </td>
                      <td>
                        Operations
                      </td>
                      <td>
                        Lunch
                        <small>
                          Garden bowl
                        </small>
                      </td>
                      <td>
                        12:39 pm
                      </td>
                      <td>
                        <label class="status">
                          Approved
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <b>
                          Amantle Ndlovu
                        </b>
                        <small>
                          EMP-2714
                        </small>
                      </td>
                      <td>
                        People
                      </td>
                      <td>
                        Lunch
                        <small>
                          Herb grilled chicken
                        </small>
                      </td>
                      <td>
                        12:35 pm
                      </td>
                      <td>
                        <label class="status">
                          Approved
                        </label>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </article>
            <article class="dash-panel period">
              <header>
                <div>
                  <small>
                    SERVICE STATUS
                  </small>
                  <h2>
                    Meal period
                  </h2>
                </div>
                <span class="live">
                  ● LIVE
                </span>
              </header>
              <p class="period-name">
                Lunch service
              </p>
              <p>
                Serving hours
                <b>
                  12:00 – 14:00
                </b>
              </p>
              <p>
                Status
                <b class="in-service">
                  In service
                </b>
              </p>
              <div class="meter">
                <i>
                </i>
              </div>
              <small>
                62% complete · ends in 52 minutes
              </small>
            </article>
          </section>
          <footer class="dash-footer">
            © {{ date('Y') }} ScanServe · Demonstration data
          </footer>
        </div>
      </main>
    </div>
    <script src="{{ url('/assets/admin.js') }}" defer>
    </script>
  </body>
</html>
