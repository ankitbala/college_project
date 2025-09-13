<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = md5($_POST['password']); // You can upgrade to password_hash later
    $course = $_POST['course'];

    // File upload
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $document = $targetDir . basename($_FILES["document"]["name"]);
    move_uploaded_file($_FILES["document"]["tmp_name"], $document);

    $sql = "INSERT INTO users (fullname, email, phone, password, course, document) 
            VALUES ('$fullname','$email','$phone','$password','$course','$document')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful! Please login.'); window.location='login.html';</script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
