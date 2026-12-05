<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Sanitize incoming inputs
$full_name  = trim($_POST['full_name'] ?? '');
$usn        = strtoupper(trim($_POST['usn'] ?? ''));
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$department = trim($_POST['department'] ?? '');
$semester   = trim($_POST['semester'] ?? '');
$address    = trim($_POST['address'] ?? '');

$errors = [];

// 1. Validate Full Name
if ($full_name === '') {
    $errors['full_name'] = 'Full Name is required.';
} elseif (!preg_match("/^[a-zA-Z\s.'-]{3,100}$/", $full_name)) {
    $errors['full_name'] = 'Full Name must contain only valid letters and spaces (3–100 characters).';
}

// 2. Validate USN
if ($usn === '') {
    $errors['usn'] = 'USN is required.';
} elseif (!preg_match('/^[A-Z0-9]{5,20}$/', $usn)) {
    $errors['usn'] = 'USN must be 5 to 20 alphanumeric characters without spaces.';
}

// 3. Validate Email
if ($email === '') {
    $errors['email'] = 'Email Address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please provide a valid email address.';
}

// 4. Validate Phone Number (exactly 10 digits)
if ($phone === '') {
    $errors['phone'] = 'Phone Number is required.';
} elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors['phone'] = 'Phone Number must contain exactly 10 digits.';
}

// 5. Validate Department
if ($department === '' || !in_array($department, $DEPARTMENTS, true)) {
    $errors['department'] = 'Please select a valid Department.';
}

// 6. Validate Semester
if ($semester === '' || !in_array($semester, $SEMESTERS, true)) {
    $errors['semester'] = 'Please select a valid Semester.';
}

// 7. Validate Address
if ($address === '') {
    $errors['address'] = 'Residential Address is required.';
} elseif (strlen($address) < 10) {
    $errors['address'] = 'Address must be at least 10 characters long.';
}

// 8. Check Duplicate USN in MySQL using Prepared Statement
if (!isset($errors['usn'])) {
    $checkStmt = $pdo->prepare("SELECT id FROM students WHERE usn = :usn LIMIT 1");
    $checkStmt->execute([':usn' => $usn]);
    if ($checkStmt->fetch()) {
        $errors['usn'] = "Duplicate Registration: A student with USN '$usn' is already registered.";
    }
}

// Redirect back with errors if validation failed
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = [
        'full_name'  => $full_name,
        'usn'        => $usn,
        'email'      => $email,
        'phone'      => $phone,
        'department' => $department,
        'semester'   => $semester,
        'address'    => $address,
    ];
    $_SESSION['general_error'] = 'Please correct the highlighted errors below and resubmit.';
    header('Location: register.php');
    exit;
}

// 9. Insert verified student record into MySQL using Prepared Statement
try {
    $insertSql = "INSERT INTO students (full_name, usn, email, phone, department, semester, address)
                  VALUES (:full_name, :usn, :email, :phone, :department, :semester, :address)";
    $stmt = $pdo->prepare($insertSql);
    $inserted = $stmt->execute([
        ':full_name'  => $full_name,
        ':usn'        => $usn,
        ':email'      => $email,
        ':phone'      => $phone,
        ':department' => $department,
        ':semester'   => $semester,
        ':address'    => $address,
    ]);

    if ($inserted) {
        $newStudentId = (int)$pdo->lastInsertId();
        $_SESSION['confirmed_student_id'] = $newStudentId;
        header('Location: confirmation.php?id=' . $newStudentId);
        exit;
    }
} catch (PDOException $e) {
    // Handle race-condition duplicate USN key violation (SQLSTATE 23000)
    if ($e->getCode() == 23000) {
        $_SESSION['form_errors'] = ['usn' => "USN '$usn' is already registered in the database."];
    } else {
        error_log("Insert Error: " . $e->getMessage());
        $_SESSION['general_error'] = 'A database error occurred while saving your registration. Please try again.';
    }
    $_SESSION['form_old'] = $_POST;
    header('Location: register.php');
    exit;
}