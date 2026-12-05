<?php
require_once __DIR__ . '/db.php';
$pageTitle = 'Home – Build Your Future With Us';

// Fetch live statistics from MySQL
$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalDepartments = (int)$pdo->query("SELECT COUNT(DISTINCT department) FROM students")->fetchColumn();

// Fetch 5 most recently registered students
$recentStmt = $pdo->query("SELECT id, full_name, usn, department, semester, created_at FROM students ORDER BY created_at DESC, id DESC LIMIT 5");
$recentStudents = $recentStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3">
                    <i class="bi bi-stars"></i>
                    <span>Official Campus Career &amp; Student Registration Portal</span>
                </div>
                <h1 class="display-4 fw-extrabold mb-3 lh-sm">
                    Build Your Future <span class="text-gradient-cyan">With Us</span>
                </h1>
                <p class="lead text-light opacity-75 mb-4 pe-lg-4">
                    Create your verified academic &amp; placement profile on our Naukri-inspired student registration portal. Connect your USN, department credentials, and semester milestones with campus recruiters in seconds.
                </p>

                <!-- Quick Hero Search Bar -->
                <form action="search.php" method="GET" class="bg-white p-2 rounded-pill shadow-lg mb-4 d-flex align-items-center" style="max-width: 560px;">
                    <span class="ps-3 text-primary"><i class="bi bi-search fs-5"></i></span>
                    <input type="text" name="query" class="form-control border-0 shadow-none" placeholder="Search registered student by name..." required>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4 py-2 fw-semibold text-nowrap">
                        Search
                    </button>
                </form>

                <!-- Primary CTA Buttons -->
                <div class="d-flex flex-wrap gap-3">
                    <a href="register.php" class="btn btn-gradient-primary btn-lg rounded-pill px-4 py-3 fw-bold shadow">
                        <i class="bi bi-person-plus-fill me-2"></i>Register Now
                    </a>
                    <a href="search.php" class="btn btn-outline-light btn-lg rounded-pill px-4 py-3 fw-semibold">
                        <i class="bi bi-search me-2"></i>Search Student
                    </a>
                </div>
            </div>

            <!-- Right Side Illustration Card -->
            <div class="col-lg-5">
                <div class="hero-illustration-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-info bg-opacity-25 p-3 text-info">
                                <i class="bi bi-mortarboard-fill fs-3"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold text-white">Verified Student Profile</h5>
                                <small class="text-info">Placement Readiness System</small>
                            </div>
                        </div>
                        <span class="badge bg-success rounded-pill px-3 py-2">Active</span>
                    </div>

                    <!-- Custom SVG Career Illustration -->
                    <div class="text-center my-3">
                        <svg viewBox="0 0 360 180" class="w-100" style="max-height: 170px;" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="cardGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.3"/>
                                    <stop offset="100%" stop-color="#818cf8" stop-opacity="0.3"/>
                                </linearGradient>
                            </defs>
                            <rect x="20" y="15" width="320" height="150" rx="18" fill="url(#cardGrad)" stroke="rgba(255,255,255,0.25)" stroke-width="1.5"/>
                            <circle cx="75" cy="70" r="26" fill="#38bdf8"/>
                            <path d="M62 72 L71 81 L90 61" stroke="#0f172a" stroke-width="4" fill="none" stroke-linecap="round"/>
                            <rect x="120" y="50" width="180" height="14" rx="7" fill="#ffffff" opacity="0.9"/>
                            <rect x="120" y="74" width="130" height="10" rx="5" fill="#94a3b8" opacity="0.8"/>
                            <rect x="48" y="115" width="80" height="26" rx="13" fill="#2563eb"/>
                            <rect x="140" y="115" width="80" height="26" rx="13" fill="#7c3aed"/>
                            <rect x="232" y="115" width="80" height="26" rx="13" fill="#06b6d4"/>
                        </svg>
                    </div>

                    <div class="row g-2 text-center mt-2">
                        <div class="col-4">
                            <div class="p-2 rounded-3 bg-white bg-opacity-10">
                                <div class="fw-bold fs-5 text-white"><?php echo $totalStudents; ?></div>
                                <small class="text-light opacity-75">Registered</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3 bg-white bg-opacity-10">
                                <div class="fw-bold fs-5 text-info">7</div>
                                <small class="text-light opacity-75">Branches</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3 bg-white bg-opacity-10">
                                <div class="fw-bold fs-5 text-warning">100%</div>
                                <small class="text-light opacity-75">USN Verified</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live Registration Statistics Ribbon -->
<section class="stats-wrapper">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h3 class="fw-extrabold mb-0 text-primary"><?php echo number_format($totalStudents); ?></h3>
                        <p class="text-muted mb-0 fw-medium">Total Registered Students</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center gap-3">
                    <div class="stat-icon bg-purple bg-opacity-10" style="background: rgba(124,58,237,0.12); color: #7c3aed;">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <div>
                        <h3 class="fw-extrabold mb-0" style="color: #7c3aed;">7 Streams</h3>
                        <p class="text-muted mb-0 fw-medium">Engineering Departments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h3 class="fw-extrabold mb-0 text-info">Instant Lookup</h3>
                        <p class="text-muted mb-0 fw-medium">Real-time MySQL Directory</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portal Features Section -->
<section class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold mb-2">WHY USE OUR PORTAL</span>
            <h2 class="fw-bold">Designed Like a Modern Career Platform</h2>
            <p class="text-muted mx-auto" style="max-width: 620px;">
                Streamlined candidate onboarding, duplicate USN protection, and instant student profile discovery for campus placements.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="portal-card p-4 h-100">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="bi bi-person-vcard-fill"></i>
                    </div>
                    <h5 class="fw-bold">Quick Registration</h5>
                    <p class="text-muted small mb-0">
                        Structured student profile capture with instant validation across USN, email, phone, and academic semester.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-card p-4 h-100">
                    <div class="stat-icon mb-3" style="background: rgba(124,58,237,0.12); color: #7c3aed;">
                        <i class="bi bi-fingerprint"></i>
                    </div>
                    <h5 class="fw-bold">Duplicate USN Guard</h5>
                    <p class="text-muted small mb-0">
                        Automatic uniqueness enforcement prevents duplicate registrations for the same University Seat Number.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-card p-4 h-100">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mb-3">
                        <i class="bi bi-search-heart-fill"></i>
                    </div>
                    <h5 class="fw-bold">Smart Name Search</h5>
                    <p class="text-muted small mb-0">
                        Case-insensitive partial name lookup retrieves complete candidate records directly from the database.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-card p-4 h-100">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mb-3">
                        <i class="bi bi-funnel-fill"></i>
                    </div>
                    <h5 class="fw-bold">Directory &amp; Filters</h5>
                    <p class="text-muted small mb-0">
                        Browse all registered candidates with live department filters, semester filters, and pagination.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recently Registered Students Section -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h3 class="fw-bold mb-1">Recently Registered Students</h3>
                <p class="text-muted mb-0 small">Live feed of the latest student profiles added to the database</p>
            </div>
            <a href="students.php" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                View All Registrations <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (count($recentStudents) > 0): ?>
            <div class="table-responsive rounded-4 shadow-sm border">
                <table class="table portal-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>USN</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentStudents as $index => $student): ?>
                            <tr>
                                <td class="fw-semibold text-muted"><?php echo $index + 1; ?></td>
                                <td class="fw-bold text-dark">
                                    <i class="bi bi-person-circle text-primary me-2"></i><?php echo e($student['full_name']); ?>
                                </td>
                                <td><span class="badge bg-dark-subtle text-dark font-monospace"><?php echo e($student['usn']); ?></span></td>
                                <td><span class="badge-dept"><?php echo e($student['department']); ?></span></td>
                                <td><span class="badge-sem"><?php echo e($student['semester']); ?></span></td>
                                <td class="text-muted small"><?php echo date('d M Y, h:i A', strtotime($student['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="portal-card p-5 text-center">
                <i class="bi bi-inbox fs-1 text-primary d-block mb-2"></i>
                <h5 class="fw-bold">No Students Registered Yet</h5>
                <p class="text-muted mb-3">Be the first student to register on the portal and create your placement profile.</p>
                <a href="register.php" class="btn btn-gradient-primary rounded-pill px-4">Register First Student</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>