<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'About Us';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1 class="fw-bold mb-2">About the Portal</h1>
        <p class="text-light opacity-75 mb-0">Learn about the architecture, purpose, and engineering stack behind Job Portal.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="portal-card p-4 p-md-5 h-100">
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold mb-3">OVERVIEW</span>
                    <h3 class="fw-bold mb-3">Job Portal – Student Registration and Application System</h3>
                    <p class="text-muted">
                        Inspired by enterprise recruitment platforms like Naukri.com, this web application provides engineering institutions with a centralized, digital student registration and candidate verification directory.
                    </p>
                    <p class="text-muted mb-0">
                        Instead of relying on error-prone paper registers or scattered spreadsheets, students register once using their unique University Seat Number (USN), enabling placement officers and recruiters to search, filter, and verify profiles instantaneously.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="portal-card p-4 p-md-5 h-100">
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2 fw-semibold mb-3">OBJECTIVES &amp; PURPOSE</span>
                    <h3 class="fw-bold mb-3">Key Project Objectives</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 text-muted mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Centralized Student Onboarding:</strong> Collect standardized academic, department, semester, and contact records.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Data Integrity &amp; Uniqueness:</strong> Prevent duplicate registrations by enforcing unique USN constraints on both frontend and backend.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Rapid Candidate Retrieval:</strong> Provide case-insensitive partial-name search and multi-parameter directory filtering.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Security Best Practices:</strong> Utilize PDO prepared statements and strict HTML output escaping.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Technology Stack Grid -->
        <div class="portal-card p-4 p-md-5 mb-5">
            <h3 class="fw-bold text-center mb-4">Technologies Used</h3>
            <div class="row g-3 text-center">
                <?php
                $techs = [
                    ['HTML5', 'Semantic Web Structure', 'bi-filetype-html', 'text-danger'],
                    ['CSS3', 'Custom Gradients & Animations', 'bi-filetype-css', 'text-primary'],
                    ['Bootstrap 5', 'Responsive Mobile-First Grid', 'bi-bootstrap-fill', 'text-purple'],
                    ['JavaScript & jQuery', 'Real-Time Client Validation', 'bi-filetype-js', 'text-warning'],
                    ['PHP 8 (PDO)', 'Secure Server-Side Processing', 'bi-filetype-php', 'text-info'],
                    ['MySQL', 'Relational Database Storage', 'bi-database-fill', 'text-success'],
                ];
                foreach ($techs as $t):
                ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-3 rounded-4 border bg-light h-100">
                            <i class="bi <?php echo $t[2] . ' ' . $t[3]; ?> fs-2 d-block mb-2"></i>
                            <h6 class="fw-bold mb-1"><?php echo $t[0]; ?></h6>
                            <small class="text-muted"><?php echo $t[1]; ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Benefits -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <h5 class="fw-bold text-primary"><i class="bi bi-lightning-charge-fill me-2"></i>Zero Redundancy</h5>
                    <p class="text-muted small mb-0">Unique USN validation eliminates duplicate student profiles across campus drives.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <h5 class="fw-bold text-primary"><i class="bi bi-phone-fill me-2"></i>Fully Responsive</h5>
                    <p class="text-muted small mb-0">Accessible seamlessly on smartphones, tablets, and desktop workstations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <h5 class="fw-bold text-primary"><i class="bi bi-shield-lock-fill me-2"></i>SQL Injection Safe</h5>
                    <p class="text-muted small mb-0">Every database query uses parameterized PDO prepared statements.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>