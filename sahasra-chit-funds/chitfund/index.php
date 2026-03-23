<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahasra Chit Funds – Smart Savings. Secure Future.</title>
    <meta name="description" content="Sahasra Chit Funds – Trusted chit fund services in Andhra Pradesh. Safe savings, easy loans, and secure future.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-sahasra">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <div class="logo-icon"><i class="fas fa-coins"></i></div>
            Sahasra Chit Funds
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                style="border:none;color:white;">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="plans.php">Plans</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link btn-nav-cta" href="login.php">Admin Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <span class="dot"></span> Trusted by 500+ Families
                </div>
                <h1 class="hero-title">
                    Smart Savings.<br>
                    <span class="highlight">Secure Future.</span>
                </h1>
                <p class="hero-subtitle">
                    Sahasra Chit Funds helps you save systematically and access funds when you need them most. 
                    Join our trusted community of savers across Andhra Pradesh.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="contact.php" class="btn-primary-custom">
                        <i class="fas fa-user-plus"></i> Join Now
                    </a>
                    <a href="plans.php" class="btn-outline-custom">
                        <i class="fas fa-eye"></i> View Plans
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Happy Members</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-number">₹2Cr+</div>
                        <div class="stat-label">Funds Managed</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Years of Trust</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-card">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div style="width:50px;height:50px;background:linear-gradient(135deg,var(--secondary),var(--secondary-light));border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                            💰
                        </div>
                        <div>
                            <h3 style="margin:0;font-size:1.1rem;font-weight:700;">How Chit Funds Work</h3>
                            <p style="margin:0;opacity:0.7;font-size:0.85rem;">Simple 3-step process</p>
                        </div>
                    </div>
                    <?php
                    $steps = [
                        ['icon'=>'👥','title'=>'Join a Group','desc'=>'A group of people (e.g., 10 members) join a chit fund.'],
                        ['icon'=>'💳','title'=>'Pay Monthly','desc'=>'Each member pays a fixed amount every month (e.g., ₹10,000).'],
                        ['icon'=>'🏆','title'=>'Win the Pot','desc'=>'Each month, one member wins the total collected amount through auction.'],
                    ];
                    foreach ($steps as $i => $s): ?>
                    <div class="d-flex gap-3 mb-3 <?= $i < count($steps)-1 ? 'pb-3' : '' ?>" 
                         style="<?= $i < count($steps)-1 ? 'border-bottom:1px solid rgba(255,255,255,0.1);' : '' ?>">
                        <div style="width:40px;height:40px;background:rgba(255,255,255,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">
                            <?= $s['icon'] ?>
                        </div>
                        <div>
                            <h4 style="margin:0 0 2px;font-size:0.95rem;font-weight:700;"><?= $s['title'] ?></h4>
                            <p style="margin:0;opacity:0.7;font-size:0.82rem;line-height:1.5;"><?= $s['desc'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-5 my-3" id="benefits">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Why Choose Us</div>
            <h2 class="section-title">Benefits of Sahasra Chit Funds</h2>
            <p class="section-desc mx-auto">We make saving simple, transparent, and rewarding for every family.</p>
        </div>
        <div class="row g-4">
            <?php
            $benefits = [
                ['icon'=>'fas fa-shield-alt','color'=>'blue','title'=>'Safe & Secure','desc'=>'All transactions are recorded and transparent. Your money is always accounted for with full documentation.'],
                ['icon'=>'fas fa-handshake','color'=>'green','title'=>'Trusted Since 2014','desc'=>'Over a decade of serving families in Guntur district with honesty and integrity.'],
                ['icon'=>'fas fa-rupee-sign','color'=>'gold','title'=>'Easy Loans','desc'=>'Win the chit auction and get a lump sum when you need it most — no bank queues required.'],
                ['icon'=>'fas fa-chart-line','color'=>'blue','title'=>'Systematic Savings','desc'=>'Build a savings habit effortlessly with monthly contributions that grow into significant amounts.'],
                ['icon'=>'fas fa-users','color'=>'green','title'=>'Community Based','desc'=>'Join a trusted community of neighbors and fellow village members. Stronger together.'],
                ['icon'=>'fas fa-mobile-alt','color'=>'gold','title'=>'Easy Management','desc'=>'Track your payments and group status easily through our organized management system.'],
            ];
            foreach ($benefits as $b): ?>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon icon-<?= $b['color'] ?>">
                        <i class="<?= $b['icon'] ?>"></i>
                    </div>
                    <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:10px;"><?= $b['title'] ?></h3>
                    <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.6;margin:0;"><?= $b['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Plans Preview -->
<section class="py-5" style="background:var(--primary);position:relative;overflow:hidden;">
    <div style="position:absolute;top:-50%;right:-10%;width:400px;height:400px;background:radial-gradient(circle,rgba(10,124,92,0.2) 0%,transparent 70%);border-radius:50%;"></div>
    <div class="container position-relative">
        <div class="text-center mb-5">
            <div class="section-tag" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);">Our Plans</div>
            <h2 class="section-title" style="color:white;">Chit Fund Plans for Everyone</h2>
            <p style="color:rgba(255,255,255,0.65);max-width:500px;margin:0 auto;">Choose a plan that fits your savings goal. All plans are transparent and legally compliant.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $plans = [
                ['name'=>'Silver','amount'=>'₹1 Lakh','duration'=>'10 Months','monthly'=>'₹10,000','icon'=>'🥈','popular'=>false],
                ['name'=>'Gold','amount'=>'₹5 Lakhs','duration'=>'20 Months','monthly'=>'₹25,000','icon'=>'🥇','popular'=>true],
                ['name'=>'Platinum','amount'=>'₹10 Lakhs','duration'=>'40 Months','monthly'=>'₹25,000','icon'=>'💎','popular'=>false],
            ];
            foreach ($plans as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div style="background:<?= $p['popular'] ? 'white' : 'rgba(255,255,255,0.06)' ?>;border:<?= $p['popular'] ? '2px solid white' : '1px solid rgba(255,255,255,0.15)' ?>;border-radius:var(--radius-lg);padding:36px 28px;text-align:center;transition:all 0.3s;position:relative;overflow:hidden;">
                    <?php if ($p['popular']): ?>
                    <div class="plan-badge">Popular</div>
                    <?php endif; ?>
                    <div style="font-size:2.5rem;margin-bottom:12px;"><?= $p['icon'] ?></div>
                    <h3 style="color:<?= $p['popular'] ? 'var(--primary)' : 'white' ?>;font-weight:800;font-size:1.1rem;margin-bottom:8px;"><?= $p['name'] ?> Plan</h3>
                    <div style="font-size:2.4rem;font-weight:800;color:<?= $p['popular'] ? 'var(--secondary)' : 'var(--accent)' ?>;line-height:1;margin:16px 0 6px;"><?= $p['amount'] ?></div>
                    <p style="color:<?= $p['popular'] ? 'var(--text-secondary)' : 'rgba(255,255,255,0.5)' ?>;font-size:0.85rem;margin-bottom:20px;"><?= $p['duration'] ?></p>
                    <div style="background:<?= $p['popular'] ? 'var(--light-bg)' : 'rgba(255,255,255,0.06)' ?>;border-radius:10px;padding:14px;margin-bottom:24px;">
                        <p style="margin:0;font-size:0.8rem;color:<?= $p['popular'] ? 'var(--text-secondary)' : 'rgba(255,255,255,0.5)' ?>;">Monthly Contribution</p>
                        <p style="margin:4px 0 0;font-weight:800;color:<?= $p['popular'] ? 'var(--primary)' : 'white' ?>;font-size:1.2rem;"><?= $p['monthly'] ?></p>
                    </div>
                    <a href="contact.php" style="display:block;padding:12px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;transition:all 0.2s;background:<?= $p['popular'] ? 'var(--secondary)' : 'rgba(255,255,255,0.1)' ?>;color:white;border:<?= $p['popular'] ? 'none' : '1px solid rgba(255,255,255,0.3)' ?>;">
                        Join This Plan
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="plans.php" style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:0.9rem;">
                View All Plans & Details <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 my-2">
    <div class="container">
        <div style="background:linear-gradient(135deg,var(--secondary-dark),var(--secondary));border-radius:var(--radius-lg);padding:56px 40px;text-align:center;position:relative;overflow:hidden;">
            <div style="position:absolute;top:-30%;right:-5%;width:300px;height:300px;background:radial-gradient(circle,rgba(255,255,255,0.1) 0%,transparent 70%);border-radius:50%;"></div>
            <h2 style="font-family:var(--font-display);color:white;font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:14px;">Ready to Start Your Savings Journey?</h2>
            <p style="color:rgba(255,255,255,0.8);font-size:1rem;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;">
                Join thousands of families who trust Sahasra Chit Funds for their financial needs.
            </p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="contact.php" style="background:white;color:var(--secondary);padding:14px 32px;border-radius:10px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                    <i class="fas fa-phone"></i> Contact Us Today
                </a>
                <a href="about.php" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:14px 32px;border-radius:10px;font-weight:700;text-decoration:none;">
                    Learn More About Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;background:var(--secondary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h5 style="margin:0;font-family:var(--font-display);">Sahasra Chit Funds</h5>
                </div>
                <p style="font-size:0.88rem;line-height:1.7;color:rgba(255,255,255,0.5);">
                    Trusted chit fund services for families in Andhra Pradesh since 2014. 
                    Safe, transparent, and community-driven savings.
                </p>
            </div>
            <div class="col-md-2">
                <h5>Quick Links</h5>
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="plans.php">Our Plans</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="col-md-3">
                <h5>Our Plans</h5>
                <a href="plans.php">Silver – ₹1 Lakh</a>
                <a href="plans.php">Gold – ₹5 Lakhs</a>
                <a href="plans.php">Platinum – ₹10 Lakhs</a>
            </div>
            <div class="col-md-3">
                <h5>Contact Info</h5>
                <p style="font-size:0.88rem;margin-bottom:6px;"><i class="fas fa-map-marker-alt me-2" style="color:var(--secondary);"></i>Guntur, Andhra Pradesh</p>
                <p style="font-size:0.88rem;margin-bottom:6px;"><i class="fas fa-phone me-2" style="color:var(--secondary);"></i>+91 98765 43210</p>
                <p style="font-size:0.88rem;margin-bottom:0;"><i class="fas fa-envelope me-2" style="color:var(--secondary);"></i>info@sahasrachit.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Sahasra Chit Funds. All rights reserved. | Designed with ❤️ in Andhra Pradesh</p>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
