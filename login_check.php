<?php
session_start();
include_once './db/conn.php';
// if($_POST){
//             $email = $_POST['email'] ?? '';
//             $password = $_POST['password'] ?? '';
//             $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
//             $stmt = $connect->prepare($sql);
//             $stmt->execute(['email' => $email]);
//             print_r($email);
//             var_dump($stmt);
//             $user = $stmt->fetch(PDO::FETCH_ASSOC);
//             var_dump($user);

//             // 2. Verify the password against the stored hash from the database
//             if ($user && password_verify($password, $user['password'])) {
//             // Login successful
//             session_start();
//             $_SESSION['user_id'] = $user['id'];
//             $_SESSION['user_name'] = $user['name'];
//             $_SESSION['user_role'] = $user['role'];
//             echo json_encode(['status' => 'success', 'message' => 'Login successful']);
//             } else {
//             // Invalid email or password
//             echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
//             }
//         }
if($_POST){
    $email = $_POST['email'] ? $_POST['email'] : '';
    $password = $_POST['password'] ? $_POST['password'] : '';
    $sql = "select * from users where email = '$email'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            //$_SESSION['user_email'] = $row['email'];
            $_SESSION['isloggedin'] = true;
            $_SESSION['user_id'] = $row['id'];
            Header("Location:check_otp.php");
            echo "Login Successful";
        }
    }
}
//$2y$10$fPDISwwdAm8r8Q27eBcBl.rfb77GomxhrPyDEts/sgP1SaYLNIJu2
?>