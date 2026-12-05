<?php
require_once __DIR__ . '/db.php';
$pageTitle = 'Registration Confirmed';

// Only allow confirmation display for a valid, saved MySQL record
$studentId = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_SESSION['confirmed_student_id'] ?? 0);

if ($studentId <= 0) {
    header('Location: register.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $studentId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: register.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="portal-card p-4 p-md-5 text-center">
                    <div class="success-check-circle">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold mb-2">
                        DATABASE RECORD SAVED SUCCESSFULLY
                    </span>
                    <h2 class="fw-bold text-dark mb-2">Registration Confirmed!</h2>
                    <p class="text-muted mb-4">
                        Congratulations, <strong><?php echo e($student['full_name']); ?></strong>! Your student profile has been permanently stored in the Job Portal MySQL database.
                    </p>

                    <!-- Formatted Student Details Table -->
                    <div class="table-responsive text-start rounded-4 border mb-4">
                        <table class="table table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-35 bg-light text-muted ps-4">Registration ID</th>
                                    <td class="fw-bold text-primary">#REG-<?php echo str_pad((string)$student['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Full Name</th>
                                    <td class="fw-bold"><?php echo e($student['full_name']); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">University Seat Number (USN)</th>
                                    <td><span class="badge bg-dark font-monospace fs-6"><?php echo e($student['usn']); ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Email Address</th>
                                    <td><?php echo e($student['email']); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Phone Number</th>
                                    <td><?php echo e($student['phone']); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Department</th>
                                    <td><span class="badge-dept"><?php echo e($student['department']); ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Semester</th>
                                    <td><span class="badge-sem"><?php echo e($student['semester']); ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Residential Address</th>
                                    <td><?php echo nl2br(e($student['address'])); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-muted ps-4">Registration Date &amp; Time</th>
                                    <td class="fw-semibold text-success">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        <?php echo date('d F Y, h:i:s A', strtotime($student['created_at'])); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Navigation Action Buttons -->
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-house-door me-1"></i>Home
                        </a>
                        <a href="register.php" class="btn btn-cyan-glow rounded-pill px-4 fw-semibold">
                            <i class="bi bi-person-plus me-1"></i>Register Another Student
                        </a>
                        <a href="students.php" class="btn btn-gradient-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-people-fill me-1"></i>View All Registrations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>