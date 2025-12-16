<?php
session_start(); 
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php?error=must_login_to_book"); 
    exit();
}
$user_id = (int)$_SESSION['user_id']; 
$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = [ 
    "Database" => "DLSUD", 
    "Uid" => "",   
    "PWD" => "" 
]; 

$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) {
    die("Connection Error: " . print_r(sqlsrv_errors(), true));
} 

$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$destination_id = $_POST['destination_id'] ?? null;
$travel_date_str = $_POST['travel_date'] ?? ''; 
$message = $_POST['message'] ?? '';


if (empty($full_name) || empty($email) || empty($destination_id) || empty($travel_date_str)) {
    sqlsrv_close($conn);
    die("Error: Please fill in all required fields.");
}

$travel_date = date('Y-m-d', strtotime($travel_date_str)); 

$sql_insert = "INSERT INTO user_inquiries 
               (full_name, email, travel_date, message, dest_id, inquiry_date, user_id) 
               VALUES ('" . $full_name . "', 
                       '" . $email . "', 
                       '" . $travel_date . "', 
                       '" . $message . "', 
                       " . $destination_id . ", 
                       GETDATE(),
                       " . $user_id . ")"; 

$stmt = sqlsrv_query($conn, $sql_insert);

if ($stmt === false) {
    sqlsrv_close($conn);
    error_log("SQL Error: " . print_r(sqlsrv_errors(), true));
    die("Booking Submission Failed. Please contact support.");
}


sqlsrv_close($conn);


header("Location: my_bookings.php?status=success"); 

exit();
?>