<?php

$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = [ 
    "Database" => "DLSUD", 
    "Uid" => "",   
    "PWD" => "" 
]; 


$inquiry_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) 
              or die("Error ID: Inquiry ID not specified or invalid.");

$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) {
    die("Connection Error: " . print_r(sqlsrv_errors(), true));
} 


$sql_select_inquiry = "SELECT * FROM user_inquiries WHERE inquiry_id = " . $inquiry_id;
$stmt_inquiry = sqlsrv_query($conn, $sql_select_inquiry);
$inquiry = sqlsrv_fetch_array($stmt_inquiry, SQLSRV_FETCH_ASSOC);

if (!$inquiry) {
    sqlsrv_close($conn);
    die("Error ID: Inquiry record not found in DB.");
}


$sql_select_dest = "SELECT dest_id, name FROM travel_destinations ORDER BY name";
$stmt_dest = sqlsrv_query($conn, $sql_select_dest);
$destinations = [];
while ($row = sqlsrv_fetch_array($stmt_dest, SQLSRV_FETCH_ASSOC)) {
    $destinations[] = $row;
}

sqlsrv_close($conn);


$travel_date = ($inquiry['travel_date'] instanceof DateTime) ? $inquiry['travel_date']->format('Y-m-d') : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Inquiry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-dark text-white p-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Admin Portal</h3>
            <a href="admin_inquiries.php" class="btn btn-sm btn-info">← Back to List</a>
        </div>
    </header>

    <main class="container">
        <h1 class="mb-4">Edit Inquiry #<?php echo htmlspecialchars($inquiry['inquiry_id']); ?></h1>
        
        <form action="admin_update_processor.php" method="POST" class="p-4 shadow-sm bg-light rounded">
            
            <input type="hidden" name="inquiry_id" value="<?php echo htmlspecialchars($inquiry['inquiry_id']); ?>">

            <div class="mb-3">
                <label for="fullName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullName" name="full_name" 
                       value="<?php echo htmlspecialchars($inquiry['full_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo htmlspecialchars($inquiry['email']); ?>" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label for="destination" class="form-label">Destination</label>
                    <select class="form-select" id="destination" name="dest_id" required>
                        <?php foreach ($destinations as $dest): ?>
                            <option value="<?php echo $dest['dest_id']; ?>" 
                                <?php if ($dest['dest_id'] == $inquiry['dest_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($dest['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date" class="form-label">Preferred Travel Date</label>
                    <input type="date" class="form-control" id="date" name="travel_date" 
                           value="<?php echo htmlspecialchars($travel_date); ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message / Notes</label>
                <textarea class="form-control" id="message" name="message" rows="4"><?php echo htmlspecialchars($inquiry['message']); ?></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3">Save Changes (UPDATE)</button>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>