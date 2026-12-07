<?php
session_start();
include_once './db/conn.php';
if($_POST){
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
            $stmt = $connect->prepare($sql);
            $stmt->execute(['email' => $email]);
            print_r($email);
            var_dump($stmt);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            var_dump($user);

            // 2. Verify the password against the stored hash from the database
            if ($user && password_verify($password, $user['password'])) {
            // Login successful
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            echo json_encode(['status' => 'success', 'message' => 'Login successful']);
            } else {
            // Invalid email or password
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
            }
        }
?>