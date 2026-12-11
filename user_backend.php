<?php
header('Content-Type: application/json');
include 'db/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Do NOT use print_r() or echo before json_encode()
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Name, email, and password are required.'
        ]);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Use a prepared statement to prevent SQL injection and quote errors
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, city, address, password) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $city, $address, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'User registered successfully'
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Database error: ' . mysqli_error($conn)
        ]);
    }

    mysqli_stmt_close($stmt);
    exit;
}
