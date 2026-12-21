<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('scanserve-mark.svg') }}">
    <meta name="description" content="A simpler way to manage employee meals and cafeteria operations.">
    <title>Canteen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ url('/assets/app.css') }}">
    <script src="{{ url('/assets/app.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand scanserve-brand" href="/" aria-label="ScanServe home"><svg class="scanserve-mark" viewBox="0 0 48 48" aria-hidden="true"><path d="M17 4H11a7 7 0 0 0-7 7v6M31 4h6a7 7 0 0 1 7 7v6M4 31v6a7 7 0 0 0 7 7h6M44 31v6a7 7 0 0 1-7 7h-6"/><path class="mark-green" d="M10 29h28l-3 7H13l-3-7ZM16 25c1-6 5-10 11-10 4 0 7 2 9 5M27 10v5M29 23l4 4 9-10"/></svg><span class="scanserve-name"><b>Scan</b><strong>Serve</strong><small>CANTEEN &amp; CATERING PLATFORM</small></span></a>
            <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-navigation"><span></span><span></span></button>
            <nav class="main-nav" id="main-navigation" aria-label="Main navigation">
                <a class="nav-current" href="/">Home</a>
                <a href="/how-it-works">How It Works</a>
                <a href="/support">Help &amp; Support</a>
                <a class="nav-signin" href="/login">Sign In <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>
    <main>
        <section class="hero" id="home">
            <div class="container hero-layout">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> Smarter cafeteria management</p>
                    <h1>Good meals.<br><em>Simpler management.</em></h1>
                    <p class="hero-lede">One seamless platform for managing employee meals and cafeteria operations.</p>
                    <div class="hero-actions">
                        <a class="button-primary" href="/login">Get started <span aria-hidden="true">↗</span></a>
                        <a class="button-secondary" href="#platform">Explore platform <span aria-hidden="true">↓</span></a>
                    </div>
                </div>
                <div class="hero-photo-wrap">
                    <img class="hero-photo" src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&amp;fit=crop&amp;w=1400&amp;q=88" alt="Fresh lunch bowl with greens, vegetables and grains" fetchpriority="high">
                    <div class="photo-caption"><span>FRESHLY MADE, READY TO GO</span><span>01 / 01</span></div>
                    <div class="meal-preview"><span class="meal-preview-image" aria-hidden="true"></span><span><small>TODAY’S LUNCH</small><b>Harvest bowl</b></span><span class="meal-arrow" aria-hidden="true">↗</span></div>
                    <div class="approved-badge"><span aria-hidden="true">✓</span> Approved</div>
                </div>
            </div>
            <div class="container hero-foot"><span>MADE FOR THE EVERYDAY</span><a href="#platform" aria-label="Scroll to platform features">SCROLL TO EXPLORE <span aria-hidden="true">↓</span></a></div>
        </section>
        <section class="platform-strip" id="platform">
            <div class="container platform-inner">
                <h2>Everything connected.<br><em>One simple experience.</em></h2>
                <div class="feature-labels"><span><i>01</i> Employee access</span><span><i>02</i> Smart meal selection</span><span><i>03</i> Real-time tracking</span></div>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="container footer-inner"><a class="brand scanserve-brand footer-brand" href="/" aria-label="ScanServe home"><svg class="scanserve-mark" viewBox="0 0 48 48" aria-hidden="true"><path d="M17 4H11a7 7 0 0 0-7 7v6M31 4h6a7 7 0 0 1 7 7v6M4 31v6a7 7 0 0 0 7 7h6M44 31v6a7 7 0 0 1-7 7h-6"/><path class="mark-green" d="M10 29h28l-3 7H13l-3-7ZM16 25c1-6 5-10 11-10 4 0 7 2 9 5M27 10v5M29 23l4 4 9-10"/></svg><span class="scanserve-name"><b>Scan</b><strong>Serve</strong><small>CANTEEN &amp; CATERING PLATFORM</small></span></a><span class="copyright">© {{ date('Y') }} ScanServe</span><div class="footer-links"><a href="/how-it-works">How It Works</a><a href="/support">Help &amp; Support</a><a href="/privacy">Privacy</a></div></div>
    </footer>
</body>
</html>
