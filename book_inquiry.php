<?php

include 'header.php'; 


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    
    header("Location: login.php?error=must_login_to_book"); 
    exit();
}


$current_user_name = htmlspecialchars($_SESSION['complete_name']);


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


$sql_select = "SELECT dest_id, name FROM travel_destinations ORDER BY name";

$stmt_select = sqlsrv_query($conn, $sql_select);
$destinations = [];
if ($stmt_select !== false) {
    while ($row = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC)) {
        $destinations[] = $row;
    }
}
sqlsrv_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Trip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="text-center mb-4 text-primary">Book Your Adventure</h1>
                <p class="lead text-center mb-5 text-muted">Since you are logged in, this booking will be saved directly to your account!</p>

                <form action="process_booking.php" method="POST" class="p-4 shadow-sm bg-light rounded">
                    
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" name="full_name" 
                               value="<?php echo $current_user_name; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="destination" class="form-label">Destination of Interest</label>
                            <select class="form-select" id="destination" name="destination_id" required>
                                <option value="" disabled selected>Select a Destination</option>
                                <?php foreach ($destinations as $dest): ?>
                                    <option value="<?php echo $dest['dest_id']; ?>">
                                        <?php echo htmlspecialchars($dest['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Preferred Travel Date</label>
                            <input type="date" class="form-control" id="date" name="travel_date" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message / Specific Request</label>
                        <textarea class="form-control" id="message" name="message" rows="4"></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 mt-3">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">© 2025  Bookit. All rights reserved</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>