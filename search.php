<?php
require_once __DIR__ . '/db.php';
$pageTitle = 'Search Student';

$searchQuery = trim($_GET['query'] ?? '');
$hasSearched = isset($_GET['query']);
$results = [];

if ($hasSearched && $searchQuery !== '') {
    // Case-insensitive partial name search using MySQL LOWER() and LIKE with prepared statement
    $sql = "SELECT * FROM students
            WHERE LOWER(full_name) LIKE LOWER(:search)
            ORDER BY created_at DESC, id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':search' => '%' . $searchQuery . '%']);
    $results = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1 class="fw-bold mb-2">Search Registered Students</h1>
        <p class="text-light opacity-75 mb-0">Verify candidate registration records instantly by entering a full or partial student name.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Search Box Card -->
        <div class="portal-card p-4 p-md-5 mb-5">
            <form action="search.php" method="GET" class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <label for="searchInput" class="form-label fw-semibold">Student Name</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white text-primary border-end-0 rounded-start-4">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="searchInput"
                            name="query"
                            class="form-control border-start-0 rounded-end-4"
                            placeholder="Enter student's full name..."
                            value="<?php echo e($searchQuery); ?>"
                            required
                        >
                    </div>
                </div>
                <div class="col-lg-4 d-flex gap-2 align-self-end">
                    <button type="submit" class="btn btn-gradient-primary btn-lg rounded-pill px-4 fw-bold flex-grow-1">
                        <i class="bi bi-search me-1"></i>Search
                    </button>
                    <a href="search.php" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-semibold">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Search Results Output -->
        <?php if ($hasSearched && $searchQuery !== ''): ?>
            <?php if (count($results) > 0): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        Found <?php echo count($results); ?> Matching Student<?php echo count($results) > 1 ? 's' : ''; ?> for "<?php echo e($searchQuery); ?>"
                    </h4>
                </div>

                <div class="row g-4">
                    <?php foreach ($results as $student): ?>
                        <div class="col-md-6">
                            <div class="portal-card p-4 h-100 border-start border-4 border-primary">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1"><?php echo e($student['full_name']); ?></h5>
                                        <span class="badge bg-dark font-monospace">USN: <?php echo e($student['usn']); ?></span>
                                    </div>
                                    <span class="badge-sem"><?php echo e($student['semester']); ?></span>
                                </div>

                                <div class="mb-3">
                                    <span class="badge-dept"><?php echo e($student['department']); ?></span>
                                </div>

                                <ul class="list-unstyled small text-muted d-flex flex-column gap-2 mb-0 pt-2 border-top">
                                    <li>
                                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                                        <strong>Email:</strong> <?php echo e($student['email']); ?>
                                    </li>
                                    <li>
                                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                                        <strong>Phone:</strong> <?php echo e($student['phone']); ?>
                                    </li>
                                    <li>
                                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                        <strong>Address:</strong> <?php echo e($student['address']); ?>
                                    </li>
                                    <li>
                                        <i class="bi bi-calendar-event-fill text-success me-2"></i>
                                        <strong>Registration Date:</strong> <?php echo date('d M Y, h:i A', strtotime($student['created_at'])); ?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <!-- Student Does Not Exist State -->
                <div class="portal-card p-5 text-center mx-auto" style="max-width: 620px;">
                    <div class="rounded-circle bg-warning bg-opacity-15 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 76px; height: 76px;">
                        <i class="bi bi-person-x-fill fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">No registered student found.</h3>
                    <p class="text-muted mb-4">
                        We could not find any registered student matching <strong>"<?php echo e($searchQuery); ?>"</strong> in the database. Would you like to register this student now?
                    </p>
                    <a href="register.php" class="btn btn-gradient-primary btn-lg rounded-pill px-4 fw-bold">
                        <i class="bi bi-person-plus-fill me-2"></i>Register New Student
                    </a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>