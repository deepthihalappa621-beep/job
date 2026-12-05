<?php
require_once __DIR__ . '/db.php';
$pageTitle = 'Contact Us';

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $senderName  = trim($_POST['sender_name'] ?? '');
    $senderEmail = trim($_POST['sender_email'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $message     = trim($_POST['message'] ?? '');

    if ($senderName === '' || $senderEmail === '' || $subject === '' || $message === '') {
        $errorMsg = 'All fields are required. Please complete the form.';
    } elseif (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (sender_name, sender_email, subject, message) VALUES (:name, :email, :subject, :message)");
        $stmt->execute([
            ':name'    => $senderName,
            ':email'   => $senderEmail,
            ':subject' => $subject,
            ':message' => $message,
        ]);
        $successMsg = 'Thank you, ' . e($senderName) . '! Your message has been received by the Placement & Registration Desk.';
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1 class="fw-bold mb-2">Contact Us</h1>
        <p class="text-light opacity-75 mb-0">Have questions about student registration or USN verification? Reach out to our team.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="portal-card p-4 p-md-5 h-100">
                    <h4 class="fw-bold mb-4">Get In Touch</h4>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex gap-3">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary flex-shrink-0">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Campus Address</h6>
                                <p class="text-muted small mb-0">Department of Training &amp; Placement, Main Engineering Block, Bengaluru, Karnataka – 560001</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="stat-icon bg-info bg-opacity-10 text-info flex-shrink-0">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Support</h6>
                                <p class="text-muted small mb-0">placements@jobportal-edu.in<br>support@jobportal-edu.in</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="stat-icon bg-success bg-opacity-10 text-success flex-shrink-0">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Phone Helpline</h6>
                                <p class="text-muted small mb-0">+91 80 2345 6789<br>Mon – Sat, 9:00 AM – 5:30 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="portal-card p-4 p-md-5">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>

                    <?php if ($successMsg): ?>
                        <div class="alert alert-success rounded-4">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo $successMsg; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($errorMsg): ?>
                        <div class="alert alert-danger rounded-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e($errorMsg); ?>
                        </div>
                    <?php endif; ?>

                    <form id="contactForm" action="contact.php" method="POST" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Name <span class="required-star">*</span></label>
                                <input type="text" name="sender_name" class="form-control" placeholder="Enter your full name" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address <span class="required-star">*</span></label>
                                <input type="email" name="sender_email" class="form-control" placeholder="Enter your email" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subject <span class="required-star">*</span></label>
                                <input type="text" name="subject" class="form-control" placeholder="e.g., USN Correction / Registration Inquiry" required>
                                <div class="invalid-feedback">Please enter a subject.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Message <span class="required-star">*</span></label>
                                <textarea name="message" rows="4" class="form-control" placeholder="Write your message here..." required></textarea>
                                <div class="invalid-feedback">Please enter your message.</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit_contact" class="btn btn-gradient-primary rounded-pill px-5 py-2 fw-bold">
                                    <i class="bi bi-send-fill me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>