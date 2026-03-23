<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us – Sahasra Chit Funds</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-sahasra">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <div class="logo-icon"><i class="fas fa-coins"></i></div>
            Sahasra Chit Funds
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" style="border:none;color:white;">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="plans.php">Plans</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2"><a class="nav-link btn-nav-cta" href="login.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Hero -->
<div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));padding:64px 0 48px;">
    <div class="container text-center">
        <div class="section-tag" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);">Our Story</div>
        <h1 style="font-family:var(--font-display);color:white;font-size:clamp(1.8rem,4vw,2.8rem);margin-top:12px;">About Sahasra Chit Funds</h1>
        <p style="color:rgba(255,255,255,0.65);max-width:560px;margin:12px auto 0;font-size:1rem;">
            A decade of trust, transparency, and transforming lives through community savings.
        </p>
    </div>
</div>

<!-- Company Intro -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="section-tag">Who We Are</div>
                <h2 class="section-title">Building Financial Security, One Chit at a Time</h2>
                <p style="color:var(--text-secondary);font-size:0.95rem;line-height:1.8;margin-bottom:16px;">
                    Founded in 2014, Sahasra Chit Funds began as a small community savings group in Guntur district, 
                    Andhra Pradesh. Today, we proudly serve over 500 families across the region, managing funds 
                    worth crores of rupees with complete transparency.
                </p>
                <p style="color:var(--text-secondary);font-size:0.95rem;line-height:1.8;margin-bottom:24px;">
                    Our founder, Shri Venkata Raju Garu, started this organization with a simple belief: 
                    every family deserves access to organized savings and credit, regardless of their income level.
                    We are registered and operate in full compliance with the Chit Funds Act, 1982.
                </p>
                <div class="row g-3">
                    <?php
                    $facts = [
                        ['value'=>'2014','label'=>'Founded'],
                        ['value'=>'500+','label'=>'Members'],
                        ['value'=>'₹2Cr+','label'=>'Managed'],
                        ['value'=>'100%','label'=>'Transparent'],
                    ];
                    foreach ($facts as $f): ?>
                    <div class="col-6">
                        <div style="background:var(--light-bg);border-radius:12px;padding:20px;text-align:center;">
                            <div style="font-size:1.8rem;font-weight:800;color:var(--primary);"><?= $f['value'] ?></div>
                            <div style="font-size:0.8rem;color:var(--text-secondary);font-weight:600;margin-top:2px;"><?= $f['label'] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div style="background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:var(--radius-lg);padding:40px;color:white;">
                    <div style="font-size:2.5rem;margin-bottom:16px;">🤝</div>
                    <h3 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:16px;">Our Commitment</h3>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:14px;">
                        <?php
                        $commitments = [
                            'Monthly auction conducted openly and fairly',
                            'All transactions recorded and available for review',
                            'Timely disbursement of chit funds to winners',
                            'Registered under Chit Funds Act, 1982',
                            'No hidden charges or surprise deductions',
                            'Personal support for every member',
                        ];
                        foreach ($commitments as $c): ?>
                        <li style="display:flex;align-items:flex-start;gap:12px;font-size:0.9rem;line-height:1.5;">
                            <span style="color:var(--accent);font-size:1rem;flex-shrink:0;margin-top:1px;">✓</span>
                            <?= $c ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Our Purpose</div>
            <h2 class="section-title">Mission & Vision</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="feature-card" style="border-top:4px solid var(--secondary);">
                    <div style="font-size:2.5rem;margin-bottom:16px;">🎯</div>
                    <h3 style="font-size:1.2rem;font-weight:700;color:var(--primary);margin-bottom:14px;">Our Mission</h3>
                    <p style="color:var(--text-secondary);font-size:0.95rem;line-height:1.8;margin:0;">
                        To empower individuals and families in rural and semi-urban Andhra Pradesh with a 
                        safe, transparent, and accessible chit fund platform that promotes financial inclusion, 
                        systematic savings habits, and easy access to credit without the complexity of formal banking.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-card" style="border-top:4px solid var(--accent);">
                    <div style="font-size:2.5rem;margin-bottom:16px;">🌟</div>
                    <h3 style="font-size:1.2rem;font-weight:700;color:var(--primary);margin-bottom:14px;">Our Vision</h3>
                    <p style="color:var(--text-secondary);font-size:0.95rem;line-height:1.8;margin:0;">
                        To become the most trusted and technology-enabled chit fund organization in Andhra Pradesh, 
                        serving 10,000+ families by 2030 — making financial security a reality for every household, 
                        regardless of geography or income level.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Our Team</div>
            <h2 class="section-title">The People Behind Sahasra</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $team = [
                ['name'=>'Venkata Raju','role'=>'Founder & CEO','emoji'=>'👨‍💼','exp'=>'15+ years in Finance'],
                ['name'=>'Sujatha Devi','role'=>'Operations Head','emoji'=>'👩‍💼','exp'=>'10+ years Experience'],
                ['name'=>'Kiran Babu','role'=>'Accounts Manager','emoji'=>'👨‍💻','exp'=>'8+ years in Accounting'],
            ];
            foreach ($team as $t): ?>
            <div class="col-md-4 col-sm-6">
                <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;text-align:center;transition:all 0.3s;">
                    <div style="width:72px;height:72px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.8rem;">
                        <?= $t['emoji'] ?>
                    </div>
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:4px;"><?= $t['name'] ?></h3>
                    <p style="color:var(--secondary);font-size:0.85rem;font-weight:600;margin-bottom:8px;"><?= $t['role'] ?></p>
                    <p style="color:var(--text-secondary);font-size:0.82rem;margin:0;"><?= $t['exp'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;background:var(--secondary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;"><i class="fas fa-coins"></i></div>
                    <h5 style="margin:0;font-family:var(--font-display);">Sahasra Chit Funds</h5>
                </div>
                <p style="font-size:0.88rem;line-height:1.7;color:rgba(255,255,255,0.5);">Trusted chit fund services for families in Andhra Pradesh since 2014.</p>
            </div>
            <div class="col-md-2"><h5>Quick Links</h5><a href="index.php">Home</a><a href="about.php">About Us</a><a href="plans.php">Our Plans</a><a href="contact.php">Contact</a></div>
            <div class="col-md-3"><h5>Contact Info</h5>
                <p style="font-size:0.88rem;margin-bottom:6px;"><i class="fas fa-map-marker-alt me-2" style="color:var(--secondary);"></i>Guntur, Andhra Pradesh</p>
                <p style="font-size:0.88rem;margin-bottom:6px;"><i class="fas fa-phone me-2" style="color:var(--secondary);"></i>+91 98765 43210</p>
            </div>
        </div>
        <div class="footer-bottom"><p>&copy; <?= date('Y') ?> Sahasra Chit Funds. All rights reserved.</p></div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
