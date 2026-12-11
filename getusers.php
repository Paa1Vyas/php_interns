<?php
header('Content-Type: application/json');
include "./db/conn.php";
session_start();

// Select only safe columns (never send passwords to the frontend)
$sql = "SELECT id, name, email, city, address FROM users WHERE role = 'user'";
$result = mysqli_query($conn, $sql);

$users = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row; // Add each user to the array
    }
    echo json_encode([
        'status' => 'success',
        'data'   => $users
    ]);
} else {
    echo json_encode([
        'status'  => 'empty',
        'message' => 'No users found',
        'data'    => []
    ]);
}
exit;
