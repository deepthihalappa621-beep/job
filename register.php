<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Student Registration';

// Retrieve old input and server validation errors if redirected back from process.php
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
$generalError = $_SESSION['general_error'] ?? '';

unset($_SESSION['form_errors'], $_SESSION['form_old'], $_SESSION['general_error']);

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1 class="fw-bold mb-2">Student Registration</h1>
        <p class="text-light opacity-75 mb-0">Complete your academic &amp; contact profile to join the Job Portal registry.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php if (!empty($generalError)): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Registration Failed:</strong> <?php echo e($generalError); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="portal-card overflow-hidden">
                    <div class="form-header-banner">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white bg-opacity-20 rounded-4 p-3">
                                <i class="bi bi-person-plus-fill fs-3 text-white"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1">Candidate Registration Form</h4>
                                <p class="mb-0 small opacity-75">Fields marked with <span class="text-warning fw-bold">*</span> are mandatory</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 p-md-5">
                        <form id="studentRegistrationForm" action="process.php" method="POST" novalidate>
                            <div class="row g-3">
                                <!-- 1. Full Name -->
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label fw-semibold">
                                        Full Name <span class="required-star">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control <?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>"
                                        id="full_name"
                                        name="full_name"
                                        placeholder="e.g., Rahul Sharma"
                                        value="<?php echo e($old['full_name'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['full_name'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 2. USN -->
                                <div class="col-md-6">
                                    <label for="usn" class="form-label fw-semibold">
                                        USN (University Seat Number) <span class="required-star">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control text-uppercase <?php echo isset($errors['usn']) ? 'is-invalid' : ''; ?>"
                                        id="usn"
                                        name="usn"
                                        placeholder="e.g., 1RV22CS101"
                                        value="<?php echo e($old['usn'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['usn'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 3. Email Address -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">
                                        Email Address <span class="required-star">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                        id="email"
                                        name="email"
                                        placeholder="e.g., rahul.sharma@college.edu"
                                        value="<?php echo e($old['email'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['email'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 4. Phone Number -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">
                                        Phone Number (10 Digits) <span class="required-star">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>"
                                        id="phone"
                                        name="phone"
                                        maxlength="10"
                                        placeholder="e.g., 9876543210"
                                        value="<?php echo e($old['phone'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['phone'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 5. Department Dropdown -->
                                <div class="col-md-6">
                                    <label for="department" class="form-label fw-semibold">
                                        Department <span class="required-star">*</span>
                                    </label>
                                    <select
                                        class="form-select <?php echo isset($errors['department']) ? 'is-invalid' : ''; ?>"
                                        id="department"
                                        name="department"
                                        required
                                    >
                                        <option value="">-- Select Engineering Department --</option>
                                        <?php foreach ($DEPARTMENTS as $dept): ?>
                                            <option value="<?php echo e($dept); ?>" <?php echo (($old['department'] ?? '') === $dept) ? 'selected' : ''; ?>>
                                                <?php echo e($dept); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['department'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 6. Semester Dropdown -->
                                <div class="col-md-6">
                                    <label for="semester" class="form-label fw-semibold">
                                        Semester <span class="required-star">*</span>
                                    </label>
                                    <select
                                        class="form-select <?php echo isset($errors['semester']) ? 'is-invalid' : ''; ?>"
                                        id="semester"
                                        name="semester"
                                        required
                                    >
                                        <option value="">-- Select Current Semester --</option>
                                        <?php foreach ($SEMESTERS as $sem): ?>
                                            <option value="<?php echo e($sem); ?>" <?php echo (($old['semester'] ?? '') === $sem) ? 'selected' : ''; ?>>
                                                <?php echo e($sem); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['semester'] ?? ''); ?>
                                    </div>
                                </div>

                                <!-- 7. Address Textarea -->
                                <div class="col-12">
                                    <label for="address" class="form-label fw-semibold">
                                        Residential Address <span class="required-star">*</span>
                                    </label>
                                    <textarea
                                        class="form-control <?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>"
                                        id="address"
                                        name="address"
                                        rows="3"
                                        placeholder="Enter complete door number, street, city, state, and PIN code..."
                                        required
                                    ><?php echo e($old['address'] ?? ''); ?></textarea>
                                    <div class="invalid-feedback">
                                        <?php echo e($errors['address'] ?? ''); ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex flex-column flex-sm-row justify-content-end gap-3 mt-4 pt-3 border-top">
                                <button type="button" id="clearFormBtn" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear Form
                                </button>
                                <button type="submit" name="submit_registration" class="btn btn-gradient-primary rounded-pill px-5 py-2 fw-bold shadow">
                                    <i class="bi bi-check-circle-fill me-2"></i>Submit Registration
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>