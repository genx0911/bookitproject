<?php


$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = [ "Database" => "DLSUD", "Uid" => "", "PWD" => "" ]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) {
    die("Connection Error: " . print_r(sqlsrv_errors(), true));
} 


$inquiry_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$inquiry_id) {
    die("Error ID: Inquiry ID not specified for deletion or invalid.");
}


$sql_delete = "DELETE FROM user_inquiries WHERE inquiry_id = ?";
$params = array($inquiry_id);
$stmt_delete = sqlsrv_query($conn, $sql_delete, $params);

if ($stmt_delete === false) {
    die("Error ID: Deletion Failed: " . print_r(sqlsrv_errors(), true));
}


sqlsrv_close($conn);
header("Location: admin_inquiries.php?status=deleted");
exit();
?>