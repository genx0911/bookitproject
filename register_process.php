<?php
$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = ["Database" => "DLSUD", "Uid" => "", "PWD" => ""]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { die("Connection Error: " . print_r(sqlsrv_errors(), true)); } 

$complete_name = $_POST['complete_name'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($password !== $confirm_password) { die("Error: Passwords do not match."); }

$sql_check = "SELECT user_id FROM portal_users WHERE username = '" . $username . "'";
$stmt_check = sqlsrv_query($conn, $sql_check);

if (sqlsrv_has_rows($stmt_check)) { sqlsrv_close($conn); die("Error: User with this email already exists."); }


$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql_insert = "INSERT INTO portal_users (complete_name, username, password) 
               VALUES ('" . $complete_name . "', '" . $username . "', '" . $hashed_password . "')";

$stmt_insert = sqlsrv_query($conn, $sql_insert);

if ($stmt_insert === false) { die("Registration Failed: " . print_r(sqlsrv_errors(), true)); }

sqlsrv_close($conn);

header("Location: login.php?status=success");
exit();
?>