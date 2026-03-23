<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Plans – Sahasra Chit Funds</title>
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
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link active" href="plans.php">Plans</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2"><a class="nav-link btn-nav-cta" href="login.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Hero -->
<div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));padding:64px 0 48px;">
    <div class="container text-center">
        <div class="section-tag" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);">Savings Plans</div>
        <h1 style="font-family:var(--font-display);color:white;font-size:clamp(1.8rem,4vw,2.8rem);margin-top:12px;">Our Chit Fund Plans</h1>
        <p style="color:rgba(255,255,255,0.65);max-width:500px;margin:12px auto 0;">
            Choose the right plan for your financial goals. All plans are safe, transparent, and legally registered.
        </p>
    </div>
</div>

<!-- Plans Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php
            $plans = [
                [
                    'name' => 'Silver Plan',
                    'emoji' => '🥈',
                    'amount' => 100000,
                    'monthly' => 10000,
                    'duration' => 10,
                    'members' => 10,
                    'popular' => false,
                    'color' => 'var(--primary)',
                    'features' => [
                        'Ideal for small savings goals',
                        '10 members per group',
                        'Monthly auction every month',
                        'Transparent bidding process',
                        'Get ₹1 lakh when you win',
                        'No bank account needed',
                    ]
                ],
                [
                    'name' => 'Gold Plan',
                    'emoji' => '🥇',
                    'amount' => 500000,
                    'monthly' => 25000,
                    'duration' => 20,
                    'members' => 20,
                    'popular' => true,
                    'color' => 'var(--secondary)',
                    'features' => [
                        'Best for medium-term goals',
                        '20 members per group',
                        'Monthly auction & winner',
                        'Priority customer support',
                        'Get ₹5 lakhs when you win',
                        'Ideal for business capital',
                    ]
                ],
                [
                    'name' => 'Platinum Plan',
                    'emoji' => '💎',
                    'amount' => 1000000,
                    'monthly' => 25000,
                    'duration' => 40,
                    'members' => 40,
                    'popular' => false,
                    'color' => '#b7860a',
                    'features' => [
                        'Long-term wealth building',
                        '40 members per group',
                        'Monthly auction every month',
                        'Dedicated relationship manager',
                        'Get ₹10 lakhs when you win',
                        'Best for property & investment',
                    ]
                ],
            ];
            foreach ($plans as $p): ?>
            <div class="col-lg-4 col-md-6 <?= $p['popular'] ? 'order-first order-lg-0' : '' ?>">
                <div class="plan-card <?= $p['popular'] ? 'popular' : '' ?>" style="height:100%;">
                    <?php if ($p['popular']): ?>
                    <div class="plan-badge">Most Popular</div>
                    <?php endif; ?>

                    <div style="font-size:3rem;margin-bottom:10px;"><?= $p['emoji'] ?></div>
                    <h3 style="font-size:1.2rem;font-weight:800;color:var(--primary);margin-bottom:6px;"><?= $p['name'] ?></h3>

                    <div class="plan-amount" style="color:<?= $p['color'] ?>;">
                        ₹<?= number_format($p['amount']/100000, 0) ?> Lakh<?= $p['amount'] >= 1000000 ? 's' : '' ?>
                    </div>
                    <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:24px;"><?= $p['duration'] ?> Months | <?= $p['members'] ?> Members</p>

                    <div style="background:var(--light-bg);border-radius:10px;padding:16px;margin-bottom:24px;">
                        <p style="margin:0 0 4px;font-size:0.75rem;color:var(--text-secondary);font-weight:600;text-transform:uppercase;">Monthly Contribution</p>
                        <p style="margin:0;font-size:1.6rem;font-weight:800;color:<?= $p['color'] ?>;">
                            ₹<?= number_format($p['monthly']) ?>
                        </p>
                    </div>

                    <ul style="list-style:none;padding:0;margin:0 0 28px;text-align:left;display:grid;gap:10px;">
                        <?php foreach ($p['features'] as $f): ?>
                        <li style="display:flex;align-items:flex-start;gap:10px;font-size:0.88rem;color:var(--text-secondary);">
                            <i class="fas fa-check-circle" style="color:<?= $p['color'] ?>;margin-top:2px;flex-shrink:0;"></i>
                            <?= $f ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="contact.php" class="btn-primary-custom justify-content-center w-100" 
                       style="background:<?= $p['popular'] ? 'var(--secondary)' : 'var(--primary)' ?>;">
                        <i class="fas fa-paper-plane"></i> Join This Plan
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">FAQ</div>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <?php
                    $faqs = [
                        ['q'=>'What is a chit fund?', 'a'=>'A chit fund is a type of savings scheme where a group of people contribute a fixed amount every month. Each month, one member wins the total collected amount through a bidding process called an auction.'],
                        ['q'=>'Is it safe to join a chit fund?', 'a'=>'Yes! Sahasra Chit Funds is registered under the Chit Funds Act, 1982. All transactions are documented and members can audit their records at any time.'],
                        ['q'=>'How is the monthly winner selected?', 'a'=>'Every month, an open auction is conducted. Members who need money urgently bid by offering a discount on the total amount. The member who accepts the lowest amount wins and receives the chit value minus the discount (which is shared among all members as dividend).'],
                        ['q'=>'What happens if I miss a payment?', 'a'=>'We understand emergencies happen. We work with members to make late payments. However, persistent defaults may result in removal from the group. Please inform us in advance if you face difficulties.'],
                        ['q'=>'Can I join in the middle of a chit fund?', 'a'=>'You can join a newly starting chit group. Once a group has started, new members cannot join. Contact us to know which groups are currently accepting members.'],
                    ];
                    foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item mb-2" style="border:1px solid var(--border);border-radius:10px;overflow:hidden;">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"
                                    style="font-weight:600;font-size:0.95rem;color:var(--primary);background:white;">
                                <?= $faq['q'] ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;">
                                <?= $faq['a'] ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;background:var(--secondary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;"><i class="fas fa-coins"></i></div>
                    <h5 style="margin:0;font-family:var(--font-display);">Sahasra Chit Funds</h5>
                </div>
                <p style="font-size:0.88rem;line-height:1.7;color:rgba(255,255,255,0.5);">Trusted chit fund services in Andhra Pradesh since 2014.</p>
            </div>
            <div class="col-md-3 ms-auto"><h5>Contact</h5>
                <p style="font-size:0.88rem;margin-bottom:6px;"><i class="fas fa-phone me-2" style="color:var(--secondary);"></i>+91 98765 43210</p>
                <p style="font-size:0.88rem;"><i class="fas fa-envelope me-2" style="color:var(--secondary);"></i>info@sahasrachit.com</p>
            </div>
        </div>
        <div class="footer-bottom"><p>&copy; <?= date('Y') ?> Sahasra Chit Funds. All rights reserved.</p></div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
