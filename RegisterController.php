<?php
require_once 'User.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userModel = new User();
    
    // تجميع البيانات من الـ POST
    $userData = [
        'full_name' => $_POST['full_name'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
        'user_type' => $_POST['userType'], // ستكون قيمتها 'student' أو 'patient'
        'university' => $_POST['university'] ?? null,
        'academic_year' => $_POST['academic_year'] ?? null,
        'phone' => $_POST['phone'] ?? null
    ];

    if ($userModel->register($userData)) {
        // التوجيه بناءً على نوع المستخدم
        if ($userData['user_type'] == 'student') {
            header("Location: student-dashboard.html");
        } else {
            header("Location: patient-dashboard.html");
        }
        exit();
    } else {
        echo "Error during registration.";
    }
}
?>