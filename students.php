<?php
require_once __DIR__ . '/db.php';
$pageTitle = 'All Student Registrations';

// Filter & Pagination Inputs
$searchFilter = trim($_GET['q'] ?? '');
$deptFilter   = trim($_GET['department'] ?? '');
$semFilter    = trim($_GET['semester'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 10;
$offset       = ($page - 1) * $perPage;

// Build Dynamic Prepared Statement Conditions
$conditions = [];
$params = [];

if ($searchFilter !== '') {
    $conditions[] = "(LOWER(full_name) LIKE LOWER(:q) OR LOWER(usn) LIKE LOWER(:q_usn))";
    $params[':q'] = '%' . $searchFilter . '%';
    $params[':q_usn'] = '%' . $searchFilter . '%';
}

if ($deptFilter !== '' && in_array($deptFilter, $DEPARTMENTS, true)) {
    $conditions[] = "department = :department";
    $params[':department'] = $deptFilter;
}

if ($semFilter !== '' && in_array($semFilter, $SEMESTERS, true)) {
    $conditions[] = "semester = :semester";
    $params[':semester'] = $semFilter;
}

$whereClause = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

// Total overall registered students
$overallTotal = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

// Filtered total for pagination
$countSql = "SELECT COUNT(*) FROM students $whereClause";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$filteredTotal = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($filteredTotal / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

// Fetch paginated records sorted by newest registrations
$dataSql = "SELECT * FROM students $whereClause ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset";
$dataStmt = $pdo->prepare($dataSql);
foreach ($params as $key => $val) {
    $dataStmt->bindValue($key, $val);
}
$dataStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$dataStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$dataStmt->execute();
$students = $dataStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="fw-bold mb-1">All Student Registrations</h1>
                <p class="text-light opacity-75 mb-0">Public academic directory displaying all verified student registrations from MySQL.</p>
            </div>
            <div class="bg-white bg-opacity-15 border border-light border-opacity-25 rounded-4 px-4 py-3 text-center">
                <span class="d-block small text-info fw-semibold">Total Registered Students</span>
                <span class="fs-2 fw-extrabold text-white"><?php echo number_format($overallTotal); ?></span>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <!-- Academic Privacy Notice Banner -->
        <div class="alert alert-warning border-warning rounded-4 shadow-sm d-flex align-items-start gap-3 mb-4" role="alert">
            <i class="bi bi-shield-exclamation fs-4 text-warning mt-1"></i>
            <div class="small">
                <strong>Academic Demonstration &amp; Data Privacy Notice:</strong> This directory currently displays complete registration details (including email addresses, phone numbers, and residential addresses) as required for academic evaluation. In a live production system, personal contact information should never be publicly exposed without explicit student consent. To mask sensitive fields, set <code>PRIVACY_MASK_ENABLED</code> to <code>true</code> inside <code>config.php</code>.
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="portal-card p-4 mb-4">
            <form action="students.php" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Search Name or USN</label>
                    <input type="text" name="q" class="form-control" placeholder="Search by student name or USN..." value="<?php echo e($searchFilter); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Filter by Department</label>
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($DEPARTMENTS as $dept): ?>
                            <option value="<?php echo e($dept); ?>" <?php echo ($deptFilter === $dept) ? 'selected' : ''; ?>>
                                <?php echo e($dept); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Filter by Semester</label>
                    <select name="semester" class="form-select">
                        <option value="">All Semesters</option>
                        <?php foreach ($SEMESTERS as $sem): ?>
                            <option value="<?php echo e($sem); ?>" <?php echo ($semFilter === $sem) ? 'selected' : ''; ?>>
                                <?php echo e($sem); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-gradient-primary w-100 fw-semibold">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <a href="students.php" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Directory Table -->
        <?php if (count($students) > 0): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">
                    Showing <strong><?php echo count($students); ?></strong> of <strong><?php echo $filteredTotal; ?></strong> matching records (Sorted by newest first)
                </span>
                <a href="register.php" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i>New Registration
                </a>
            </div>

            <div class="table-responsive rounded-4 shadow-sm bg-white border">
                <table class="table portal-table mb-0">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Student Name</th>
                            <th>USN</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Address</th>
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $idx => $row): ?>
                            <tr>
                                <td class="fw-semibold text-muted"><?php echo $offset + $idx + 1; ?></td>
                                <td class="fw-bold text-dark"><?php echo e($row['full_name']); ?></td>
                                <td><span class="badge bg-dark font-monospace"><?php echo e($row['usn']); ?></span></td>
                                <td><?php echo formatSensitiveField($row['email'], 'email'); ?></td>
                                <td><?php echo formatSensitiveField($row['phone'], 'phone'); ?></td>
                                <td><span class="badge-dept"><?php echo e($row['department']); ?></span></td>
                                <td><span class="badge-sem"><?php echo e($row['semester']); ?></span></td>
                                <td style="max-width: 220px;"><?php echo formatSensitiveField($row['address'], 'address'); ?></td>
                                <td class="small text-muted text-nowrap"><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Student directory pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php
                        $queryParams = $_GET;
                        for ($p = 1; $p <= $totalPages; $p++):
                            $queryParams['page'] = $p;
                            $url = 'students.php?' . http_build_query($queryParams);
                        ?>
                            <li class="page-item <?php echo ($p === $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo e($url); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        <?php else: ?>
            <div class="portal-card p-5 text-center">
                <i class="bi bi-folder2-open fs-1 text-primary d-block mb-3"></i>
                <h4 class="fw-bold">No Student Registrations Found</h4>
                <p class="text-muted mb-4">
                    There are currently no student records matching your criteria in the database.
                </p>
                <a href="register.php" class="btn btn-gradient-primary rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-person-plus me-1"></i>Register a Student Now
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>