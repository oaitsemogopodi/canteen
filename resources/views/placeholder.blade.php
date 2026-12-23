<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ url('/assets/scanserve-logo.png') }}">
    <title>{{ $title }} — Canteen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header"><div class="container nav-wrap"><a class="brand" href="/" aria-label="Canteen home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span>canteen<span class="brand-period">.</span></span></a><a class="button-secondary" href="/">Back home <span aria-hidden="true">↖</span></a></div></header>
    <main class="placeholder-page"><div class="container"><p class="eyebrow justify-content-center">Canteen platform</p><h1>{{ $title }}</h1><p>{{ $message }}</p><a class="button-primary" href="/">Return to home <span aria-hidden="true">↗</span></a></div></main>
    <footer class="site-footer"><div class="container footer-inner"><a class="brand footer-brand" href="/" aria-label="Canteen home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span>canteen<span class="brand-period">.</span></span></a><span class="copyright">© {{ date('Y') }} Canteen</span></div></footer>
</body>
</html>
