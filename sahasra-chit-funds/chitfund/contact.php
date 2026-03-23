<?php
// ============================================
// contact.php - Public Contact Form
// Sahasra Chit Funds
// ============================================

require_once 'config/db.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($message)) {
        $error = 'Please fill in your name and message.';
    } elseif (!empty($phone) && !preg_match('/^[6-9]\d{9}$/', $phone)) {
        $error = 'Please enter a valid 10-digit Indian mobile number.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, phone, email, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $message);
        if ($stmt->execute()) {
            $success = "Thank you, {$name}! We have received your enquiry and will contact you shortly.";
        } else {
            $error = 'Something went wrong. Please try again later.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us – Sahasra Chit Funds</title>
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
                <li class="nav-item"><a class="nav-link" href="plans.php">Plans</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2"><a class="nav-link btn-nav-cta" href="login.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Hero -->
<div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));padding:64px 0 48px;">
    <div class="container text-center">
        <div class="section-tag" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);">Get In Touch</div>
        <h1 style="font-family:var(--font-display);color:white;font-size:clamp(1.8rem,4vw,2.8rem);margin-top:12px;">Contact Us</h1>
        <p style="color:rgba(255,255,255,0.65);max-width:500px;margin:12px auto 0;">
            Have questions about our plans? Want to join a chit group? We're here to help you.
        </p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <h2 class="section-title" style="font-size:1.6rem;">Reach Out to Us</h2>
                <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;margin-bottom:28px;">
                    Our team is available Monday to Saturday, 9 AM to 6 PM. 
                    We speak Telugu and English.
                </p>

                <div style="display:grid;gap:20px;">
                    <?php
                    $contacts = [
                        ['icon'=>'fas fa-map-marker-alt','title'=>'Office Address','value'=>'Main Road, Nalapadu, Guntur District, Andhra Pradesh – 522601'],
                        ['icon'=>'fas fa-phone','title'=>'Phone / WhatsApp','value'=>'+91 98765 43210'],
                        ['icon'=>'fas fa-envelope','title'=>'Email','value'=>'info@sahasrachit.com'],
                        ['icon'=>'fas fa-clock','title'=>'Working Hours','value'=>'Mon – Sat: 9:00 AM – 6:00 PM'],
                    ];
                    foreach ($contacts as $c): ?>
                    <div style="display:flex;align-items:flex-start;gap:14px;">
                        <div style="width:44px;height:44px;background:rgba(10,124,92,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--secondary);flex-shrink:0;">
                            <i class="<?= $c['icon'] ?>"></i>
                        </div>
                        <div>
                            <p style="margin:0 0 2px;font-weight:700;font-size:0.85rem;color:var(--primary);"><?= $c['title'] ?></p>
                            <p style="margin:0;font-size:0.88rem;color:var(--text-secondary);line-height:1.5;"><?= $c['value'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Social / Quick Links -->
                <div style="margin-top:28px;padding:20px;background:var(--light-bg);border-radius:12px;">
                    <p style="font-size:0.85rem;font-weight:700;color:var(--primary);margin-bottom:10px;">Quick Enquiry Topics</p>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <?php
                        $topics = ['New Member Registration','Payment Help','Plan Details','Auction Dates','Withdrawal'];
                        foreach ($topics as $t): ?>
                        <span style="background:white;border:1px solid var(--border);padding:5px 12px;border-radius:50px;font-size:0.78rem;color:var(--text-secondary);cursor:pointer;"
                              onclick="document.querySelector('textarea[name=message]').value='I want to know about: <?= $t ?>'">
                            <?= $t ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="form-card">
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--primary);margin-bottom:6px;">
                        Send Us a Message
                    </h3>
                    <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:24px;">
                        Fill the form below and we'll get back to you within 24 hours.
                    </p>

                    <?php if ($success): ?>
                    <div class="alert-custom alert-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <div>
                            <strong>Message Sent Successfully!</strong><br>
                            <span style="font-size:0.88rem;"><?= htmlspecialchars($success) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="alert-custom alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Full Name *</label>
                                <input type="text" name="name" class="form-control-custom"
                                       placeholder="Your full name"
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                       required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Mobile Number</label>
                                <input type="tel" name="phone" class="form-control-custom"
                                       placeholder="10-digit mobile number"
                                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Email Address</label>
                                <input type="email" name="email" class="form-control-custom"
                                       placeholder="your@email.com"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Your Message *</label>
                                <textarea name="message" class="form-control-custom" rows="5"
                                          placeholder="Tell us about the chit fund plan you're interested in, or any questions you have..."
                                          required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-custom" style="padding:14px 32px;">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                                <p style="font-size:0.78rem;color:var(--text-light);margin:12px 0 0;">
                                    <i class="fas fa-lock me-1"></i> Your information is kept private and secure.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;background:var(--secondary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;"><i class="fas fa-coins"></i></div>
                    <h5 style="margin:0;font-family:var(--font-display);">Sahasra Chit Funds</h5>
                </div>
                <p style="font-size:0.88rem;line-height:1.7;color:rgba(255,255,255,0.5);">Trusted chit fund services in Andhra Pradesh since 2014.</p>
            </div>
            <div class="col-md-3 ms-auto"><h5>Quick Links</h5><a href="index.php">Home</a><a href="plans.php">Plans</a><a href="about.php">About</a></div>
        </div>
        <div class="footer-bottom"><p>&copy; <?= date('Y') ?> Sahasra Chit Funds. All rights reserved.</p></div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
