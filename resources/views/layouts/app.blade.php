<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ScanServe')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>

    <!-- Top Tab Navigation Section -->
    <section class="top-section">
        <div class="container">
            <ul class="nav nav-pills-custom" id="infoTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="features-tab" aria-label="Features" title="Features" data-bs-target="#features-pane" type="button" role="tab" aria-controls="features-pane" aria-selected="false">
                        <i class="bi bi-stars"></i>
                        <span class="nav-label">Features</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="how-tab" aria-label="How It Works" title="How It Works"  data-bs-target="#how-pane" type="button" role="tab" aria-controls="how-pane" aria-selected="false">
                        <i class="bi bi-gear"></i>
                        <span class="nav-label">How It Works</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contacts-tab" aria-label="Contacts" title="Contacts" data-bs-target="#contacts-pane" type="button" role="tab" aria-controls="contacts-pane" aria-selected="false">
                        <i class="bi bi-envelope"></i>
                        <span class="nav-label">Contacts</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pricing-tab" aria-label="Pricing" title="Pricing" data-bs-target="#pricing-pane" type="button" role="tab" aria-controls="pricing-pane" aria-selected="false">
                        <i class="bi bi-tag"></i>
                        <span class="nav-label">Pricing</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="terminal-tab" aria-label="Terminal Pairing" title="Terminal Pairing" data-bs-target="#terminal-pane" type="button" role="tab" aria-controls="terminal-pane" aria-selected="false">
                        <i class="bi bi-pc-display-horizontal"></i>
                        <span class="nav-label">Terminal Pairing</span>
                    </button>
                </li>
            </ul>

            <!--<p class="text-center tab-hint mb-0" id="tabHintText">
                Select a tab above to explore platform features, workflow, or contact details
            </p>-->

            <!-- Collapsible Tab Content -->
            <div class="tab-content" id="infoTabsContent">
                <!-- Features -->
                <div class="tab-pane fade" id="features-pane" role="tabpanel" aria-labelledby="features-tab">
                    <div class="info-panel-collapse">
                        <div class="info-panel">
                            <div class="row g-4 text-center text-md-start">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-2"><i class="bi bi-qr-code-scan text-success me-2"></i>RFID &amp; QR Verification</h6>
                                    <p class="small text-muted mb-0">Instant tap-or-scan employee validation prevents duplicate meal claims and buddy punching.</p>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-2"><i class="bi bi-display text-primary me-2"></i>Real-Time Kitchen Sync</h6>
                                    <p class="small text-muted mb-0">Orders flow directly from kiosk tablets to kitchen displays to eliminate paper tickets and bottlenecks.</p>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-2"><i class="bi bi-buildings text-success me-2"></i>Multi-Tenant Billing</h6>
                                    <p class="small text-muted mb-0">Manage multiple corporate clients, meal subsidies, and automated monthly invoicing from one dashboard.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How It Works -->
                <div class="tab-pane fade" id="how-pane" role="tabpanel" aria-labelledby="how-tab">
                    <div class="info-panel-collapse">
                        <div class="info-panel">
                            <div class="row g-4 text-center">
                                <div class="col-md-4">
                                    <span class="badge bg-success-subtle text-success rounded-pill mb-2">Step 1</span>
                                    <h6 class="fw-bold">Pair Kiosk Terminal</h6>
                                    <p class="small text-muted mb-0">Connect your Android/iPad cafeteria tablet using your secure Terminal Pairing Link.</p>
                                </div>
                                <div class="col-md-4">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill mb-2">Step 2</span>
                                    <h6 class="fw-bold">Employee Scans Card</h6>
                                    <p class="small text-muted mb-0">Staff tap their RFID badge or scan a QR code; eligibility and meal limits are verified in milliseconds.</p>
                                </div>
                                <div class="col-md-4">
                                    <span class="badge bg-success-subtle text-success rounded-pill mb-2">Step 3</span>
                                    <h6 class="fw-bold">Serve &amp; Reconcile</h6>
                                    <p class="small text-muted mb-0">The kitchen prepares the meal immediately while every transaction is logged for live reporting.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contacts -->
                <div class="tab-pane fade" id="contacts-pane" role="tabpanel" aria-labelledby="contacts-tab">
                    <div class="info-panel-collapse">
                        <div class="info-panel">
                            <div class="row g-4 align-items-center text-center text-md-start">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-envelope-at text-primary me-2"></i>Email Support</h6>
                                    <p class="small text-muted mb-0">support@scanserve.co.bw</p>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-telephone text-success me-2"></i>Sales &amp; Onboarding</h6>
                                    <p class="small text-muted mb-0">+267 390 0000</p>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-geo-alt text-primary me-2"></i>Location</h6>
                                    <p class="small text-muted mb-0">Gaborone, Botswana</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="tab-pane" id="pricing-pane" role="tabpanel" aria-labelledby="pricing-tab">
                    <div class="info-panel-collapse">
                        <div class="info-panel">
                            <div class="row g-4 text-center">
                                <!-- Option 1: Monthly Subscription (Start Small) -->
                                <div class="col-md-4">
                                    <div class="p-3 h-100 rounded-3 border bg-light-subtle d-flex flex-column">
                                        <h6 class="fw-bold mb-1">Service Subscription</h6>
                                        <p class="small text-muted mb-3">For startups &amp; single-site canteens</p>
                                        <div class="fs-4 fw-bold text-dark mb-1">P1,250<span class="fs-6 fw-normal text-muted">/mo</span></div>
                                        <div class="small bg-success-subtle text-success rounded-2 py-1 px-2 mb-3 fw-semibold">
                                            Or P12,500/year &bull; 2 Months Free.
                                        </div>
                                        <ul class="list-unstyled small text-muted text-start mx-auto mb-3 flex-grow-1">
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Cloud hosting &amp; live updates</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Full RFID &amp; QR scanning suite</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Automated billing &amp; reports</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Ongoing technical support</li>
                                            <li><i class="bi bi-check2 text-success me-2"></i>Cancel anytime ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â no lock-in </li>
                                        </ul>
                                        <a href="#" class="btn btn-ss-outline-green btn-sm w-100">Start Subscription</a>
                                    </div>
                                </div>

                                <!-- Option 2: 1-Year Hire Purchase (Flexible Ownership) -->
                                <div class="col-md-4">
                                    <div class="p-3 h-100 rounded-3 border border-success bg-white shadow-sm d-flex flex-column">
                                        <div class="mb-1">
                                            <span class="badge bg-success-subtle text-success rounded-pill">Flexible Ownership</span>
                                        </div>
                                        <h6 class="fw-bold mb-1">1-Year Hire Purchase</h6>
                                        <p class="small text-muted mb-3">For growing catering teams</p>
                                        <div class="fs-4 fw-bold text-dark mb-1">P3,250<span class="fs-6 fw-normal text-muted">/mo</span></div>
                                        <p class="small text-muted mb-3">12 months &bull; P39,000 total</p>
                                        <ul class="list-unstyled small text-muted text-start mx-auto mb-3 flex-grow-1">
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Spread payments over 12 months</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Full ownership after final payment</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Real-time kitchen sync included</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Priority support during term</li>
                                            <li><i class="bi bi-check2 text-success me-2"></i>1st year hosting &amp; updates included</li>
                                        </ul>
                                        <a href="#" class="btn btn-ss-green btn-sm w-100">Apply for Plan</a>
                                    </div>
                                </div>

                                <!-- Option 3: Once-Off Purchase (Full Ownership) -->
                                <div class="col-md-4">
                                    <div class="p-3 h-100 rounded-3 border bg-light-subtle d-flex flex-column">
                                        <div class="mb-1">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill">Instant Ownership</span>
                                        </div>
                                        <h6 class="fw-bold mb-1">Once-Off Purchase</h6>
                                        <p class="small text-muted mb-3">For established &amp; corporate canteens</p>
                                        <div class="fs-4 fw-bold text-dark mb-1">P35,000<span class="fs-6 fw-normal text-muted"> once-off</span></div>
                                        <p class="small text-success fw-semibold mb-3">Save P4,000 vs. Hire Purchase</p>
                                        <ul class="list-unstyled small text-muted text-start mx-auto mb-3 flex-grow-1">
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Lifetime software license</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Full RFID &amp; QR scanning suite</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Initial setup &amp; onboarding</li>
                                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>No recurring license fees</li>
                                            <li><i class="bi bi-check2 text-success me-2"></i>1st year hosting &amp; updates included</li>
                                        </ul>
                                        <a href="#contacts-tab" class="btn btn-ss-navy btn-sm w-100" onclick="document.getElementById('contacts-tab').click();">Contact Sales</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Upgrade Path & Add-Ons Note -->
                            <div class="border-top mt-4 pt-3">
                                <p class="small text-muted mb-1">
                                    <i class="bi bi-arrow-up-right-circle text-success me-1"></i>
                                    <strong>Start small, upgrade later:</strong> Upgrade from the Monthly Subscription to Once-Off or Hire 
                                    Purchase anytime.
                                    
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terminal Pairing -->
                <div class="tab-pane fade" id="terminal-pane" role="tabpanel" aria-labelledby="terminal-tab">
                    <div class="info-panel-collapse">
                        <div class="info-panel">
                            <div class="row g-4 align-items-center text-center text-md-start">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-pc-display-horizontal text-primary me-2"></i>Terminal Pairing</h6>
                                    <p class="small text-muted mb-0">Securely pair your cafeteria tablet to your ScanServe account using a unique pairing code.</p>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><i class="bi bi-tablet me-1"></i> Kiosk &amp; Kitchen Device Setup</h6>
                                    <p class="small text-muted mb-2">
                                        Enter the 8-character pairing code from Admin to link this device to your ScanServe account. 
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <form method="POST" action="{{ Route::has('kiosk.pair') ? route('kiosk.pair') : '#' }}">
                                        @csrf
                                        <label for="pairing_code" class="form-label small fw-bold text-dark">
                                            Terminal Pairing Code
                                        </label>
                                        <div class="input-group mb-2">
                                            <input
                                                type="text"
                                                id="pairing_code"
                                                name="pairing_code"
                                                value="{{ old('pairing_code') }}"
                                                maxlength="8"
                                                class="form-control pairing-code-input @error('pairing_code') is-invalid @enderror"
                                                placeholder="KGL-842"
                                                required
                                            >
                                            <button type="submit" class="btn btn-ss-navy px-3">
                                                Pair Device <i class="bi bi-arrow-right ms-1"></i>
                                            </button>
                                            @error('pairing_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <p class="text-ss-gray mb-0" style="font-size: 0.75rem;">
                                            <i class="bi bi-shield-lock me-1 text-ss-green"></i> Sets a secure device cookie valid until revoked by an admin.
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Main Hero & Auth Section -->
    <main class="hero-wrapper {{ request()->routeIs('sign-up') ? 'signup-layout' : '' }}">
        <div class="container">
            <div class="hero-columns">

                <!-- Left Column: Brand & Value Proposition -->
                <div class="hero-left">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="brand-logo">
                        <img class="vp-brand-logo" src="{{ asset('images/logo_1.png') }}" alt="ScanServe logo" width="300" height="80">

                        <!--<svg width="65" height="60" viewBox="0 0 44 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                             Scanner Corner Brackets 
                            <path d="M9 2H5C3.34315 2 2 3.34315 2 5V9" stroke="#243b6b" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M35 2H39C40.6569 2 42 3.34315 42 5V9" stroke="#243b6b" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M9 36H5C3.34315 36 2 34.6569 2 33V29" stroke="#243b6b" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M35 36H39C40.6569 36 42 34.6569 42 33V29" stroke="#243b6b" stroke-width="2.5" stroke-linecap="round"/>
                             Cloche Dome 
                            <circle cx="22" cy="10.5" r="2.2" fill="#229a4b"/>
                            <path d="M9.5 23.5C9.5 16.5964 15.0964 11 22 11C28.9036 11 34.5 16.5964 34.5 23.5H9.5Z" fill="#229a4b"/>
                            <path d="M22 14.2C25.5 14.2 28.4 16.5 29.4 19.7" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" opacity="0.5"/>
                             Serving Tray 
                            <rect x="7" y="25.5" width="30" height="3" rx="1.5" fill="#229a4b"/>
                        </svg>
                        <span class="brand-text">
                            <span class="scan">Scan</span><span class="serve">Serve</span>
                        </span>-->
                    </a>

                    <!-- Headline -->
                    <h1 class="hero-title">Stop Meal Fraud. Speed Up Canteen Queues.</h1>

                    <!-- Subtitle -->
                    <p class="hero-subtitle">
                        Staff scan an RFID or QR card to claim meals. No duplicate claims, no paper tickets, and orders sync in real time.
                    </p>

                    <!--<p class="pairing-note mb-0">
                        &copy; {{ date('Y') }} ScanServe. All Rights Reserved. <br> Designed &amp; Developed by 
                        <a href="https://sapphirepillars.com" target="_blank" rel="noopener noreferrer">Sapphire Pillars</a>
                    </p>-->

                </div>

                <!-- Right Column: Dynamic Form Card -->
                <div class="hero-right">
                    <div class="login-card text-start">
                        <div>
                            <h2>@yield('card-title')</h2>
                            @hasSection('card-subtitle')
                                <p class="card-subtitle">@yield('card-subtitle')</p>
                            @endif
                        </div>
                        <div class="card-scroll-body py-2">
                            @yield('form-content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Bottom Copyright & Legal Links -->
    <footer class="site-footer">
        <div class="container">
            <div class="row justify-content-center align-items-center g-3 small">
                <div class="col-auto"> 
                    &copy; {{ date('Y') }} ScanServe. All Rights Reserved.
                </div>
                <div class="col-auto">
                    <span class="text-decoration-none">Designed by</span> 
                    <a href="#" class="text-dark text-decoration-none hover-primary">Sapphire Pillars</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password visibility toggle for all password fields
        document.querySelectorAll('.password-toggle').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.getAttribute('data-target'));
                const icon = this.querySelector('i');
                const label = this.querySelector('span');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                    if (label) label.textContent = 'Hide';
                } else {
                    input.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                    if (label) label.textContent = 'Show';
                }
            });
        });

        // Toggle bottom tabs: click to show, click active tab again to hide
        const tabHint = document.getElementById('tabHintText');
        const tabButtons = document.querySelectorAll('#infoTabs .nav-link');
        const tabPanes = document.querySelectorAll('#infoTabsContent .tab-pane');

        tabButtons.forEach(button => {
            button.addEventListener('click', function () {
                const isAlreadyActive = this.classList.contains('active');
                const targetPane = document.querySelector(this.getAttribute('data-bs-target'));

                tabButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                tabPanes.forEach(pane => {
                    pane.classList.remove('show', 'active');
                });

                if (isAlreadyActive) {
                    if (tabHint) tabHint.style.display = '';
                } else {
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');
                    if (targetPane) targetPane.classList.add('show', 'active');
                    if (tabHint) tabHint.style.display = 'none';
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>


