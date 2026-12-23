<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>
      {{ $page }} — ScanServe
    </title>
    <link rel="stylesheet" href="{{ url('/assets/admin.css') }}">
  </head>
  <body class="dashboard-page">
    <main class="admin-placeholder">
      <p>
        ADMIN WORKSPACE
      </p>
      <h1>
        {{ $page }}
      </h1>
      <p>
        This section is prepared for a future implementation.
      </p>
      <a href="/admin/dashboard">
        ← Return to dashboard
      </a>
      <button id="placeholder-logout">
        Log out
      </button>
    </main>
    <script>
      if(!localStorage.getItem('scanserve.mock.admin.session')) location.replace('/login');document.querySelector('#placeholder-logout').addEventListener('click',()=>{localStorage.removeItem('scanserve.mock.admin.session');location.assign('/login')});
    </script>
  </body>
</html>
