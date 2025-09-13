<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // ✅ Check admin login
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: admin.php");  // redirect to admin page
        exit();
    }

    // ✅ Check student login
    $sql2 = "SELECT * FROM students WHERE email='$email' AND password='$password'";
    $result2 = $conn->query($sql2);

    if ($result2->num_rows == 1) {
        $student = $result2->fetch_assoc();
        $_SESSION['id'] = $student['id'];
        $_SESSION['role'] = "student";
        $_SESSION['status'] = $student['status'];
        header("Location: index.html");  // redirect to home page
        exit();
    }

    // ❌ Invalid login
    echo "<script>alert('Invalid email or password!'); window.location='login.html';</script>";
}
?>
