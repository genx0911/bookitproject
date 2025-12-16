<?php

session_start(); 


$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = ["Database" => "DLSUD", "Uid" => "", "PWD" => ""]; 

$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { header("Location: login.php?error=db_fail"); exit(); } 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) { sqlsrv_close($conn); header("Location: login.php?error=empty_fields"); exit(); }

$sql_lookup = "SELECT user_id, complete_name, password FROM portal_users 
               WHERE username = '" . $username . "'";
$stmt_lookup = sqlsrv_query($conn, $sql_lookup);
$user = sqlsrv_fetch_array($stmt_lookup, SQLSRV_FETCH_ASSOC);

if ($user) {
    
    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['complete_name'] = $user['complete_name'];
        $_SESSION['logged_in'] = true;

        sqlsrv_close($conn);

        if (isset($_GET['redirect']) && $_GET['redirect'] == 'book_inquiry') {
            header("Location: book_inquiry.php"); 
        } else {
            header("Location: my_bookings.php");
        }
        exit();

    } else {
        
        sqlsrv_close($conn);
        header("Location: login.php?error=invalid_credentials");
        exit();
    }
} else {
    
    sqlsrv_close($conn);
    header("Location: login.php?error=invalid_credentials");
    exit();
}
?>