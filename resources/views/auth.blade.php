<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f2">
    <link rel="icon" type="image/png" href="{{ url('/assets/scanserve-logo.png') }}">
    <title>Sign in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('/assets/auth.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-story" aria-label="Welcome to Canteen">
            <a class="brand auth-brand" href="/" aria-label="Canteen home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span>canteen<span class="brand-period">.</span></span></a>
            <img class="auth-photo" src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&amp;fit=crop&amp;w=1200&amp;q=85" alt="A fresh, colourful meal prepared for lunch">
            <div class="auth-story-copy"><span class="story-overline">A BETTER EVERYDAY</span><h1>Every meal.<br><em>A better experience.</em></h1><p>Your cafeteria experience, connected and simplified.</p></div>
            <div class="story-bottom"><span>GOOD FOOD, GOOD FLOW</span><a href="/">Back to home ↗</a></div>
        </section>
        <section class="auth-panel" aria-label="Account access">
            <div class="auth-panel-top"><a class="auth-mobile-brand brand" href="/" aria-label="Canteen home"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span>canteen<span class="brand-period">.</span></span></a><span></span></div>
            <div class="auth-content">
                <p class="auth-eyebrow">YOUR CANTEEN WORKSPACE</p>
                <h2 id="auth-title">Welcome back.</h2>
                <p class="auth-subtitle" id="auth-subtitle">Choose your role to continue to your workspace.</p>
                <div class="role-tabs" role="tablist" aria-label="Choose account role">
                    <button class="role-tab is-active" type="button" role="tab" aria-selected="true" data-role="admin"><span class="role-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg></span><b>Admin</b><small>Management</small></button>
                    <button class="role-tab" type="button" role="tab" aria-selected="false" data-role="employee"><span class="role-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.5-3.4 2.8-5.2 7-5.2s6.5 1.8 7 5.2"/></svg></span><b>Employee</b><small>Self-service</small></button>
                    <button class="role-tab" type="button" role="tab" aria-selected="false" data-role="cafeteria"><span class="role-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3v7M9 3v7M6 7h3M7.5 10v11M15 3v18M15 3c3 2 4 5 4 8h-4"/></svg></span><b>Cafeteria</b><small>Operations</small></button>
                </div>
                <div class="auth-mode-switch" role="group" aria-label="Sign in or sign up"><button class="is-active" type="button" data-mode="signin">Sign in</button><button type="button" data-mode="signup">Sign up</button></div>
                <form class="auth-form" id="auth-form" novalidate>
                    <div class="form-heading"><h3 id="form-title">Welcome back, Administrator.</h3><p id="form-description">Sign in to manage your cafeteria operations.</p></div>
                    <div class="form-fields" id="form-fields"></div>
                    <div class="form-options" id="form-options"></div>
                    <p class="form-notice" id="form-notice" hidden></p>
                    <button class="auth-submit" type="submit"><span id="submit-label">Sign in as Admin</span><span class="submit-arrow" aria-hidden="true">↗</span></button>
                    <div class="form-feedback" id="form-feedback" role="status" aria-live="polite"></div>
                </form>
                <section class="recovery-panel" id="recovery-panel" hidden>
                    <p class="form-heading"><h3 id="recovery-title">Reset your password</h3></p>
                    <p class="recovery-description" id="recovery-description">Enter your account email and we’ll show a demonstration confirmation.</p>
                    <label class="field-label" for="recovery-email">Email address <span>*</span></label><input class="auth-input" id="recovery-email" type="email" autocomplete="email" required>
                    <button class="auth-submit recovery-submit" type="button">Send reset link <span class="submit-arrow">↗</span></button>
                    <button class="back-signin" type="button">← Back to sign in</button>
                </section>
            </div>
            <div class="auth-panel-foot"><span>© {{ date('Y') }} Canteen</span><a href="/support">Need help? Contact support ↗</a></div>
        </section>
    </main>
    <script src="{{ url('/assets/auth.js') }}" defer></script>
</body>
</html>
