<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}


$user_id = (int)$_SESSION['user_id'];
$complete_name = htmlspecialchars($_SESSION['complete_name']);


$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = ["Database" => "DLSUD", "Uid" => "", "PWD" => ""]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) {
    die("Connection Error: " . print_r(sqlsrv_errors(), true));
} 


$sql_select = "SELECT i.inquiry_id, i.travel_date, i.message, t.name AS destination_name, i.inquiry_date
               FROM user_inquiries i
               JOIN travel_destinations t ON i.dest_id = t.dest_id
               WHERE i.user_id = " . $user_id . " 
               ORDER BY i.inquiry_date DESC";

$stmt_select = sqlsrv_query($conn, $sql_select);

$my_bookings = [];
if ($stmt_select !== false) {
    while ($row = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC)) {
        $my_bookings[] = $row;
    }
}
sqlsrv_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Travel Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body class="bg-light">

    <?php include 'header.php'; ?>

    <section class="py-5 text-center bg-white border-bottom shadow-sm">
        <div class="container">
            <h1 class="display-5">My Travel Inquiries</h1>
            <p class="text-muted lead">Track your requests and upcoming adventures.</p>
        </div>
    </section>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                
                <?php if (count($my_bookings) > 0): ?>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead style="background-color: var(--primary-blue); color: white;">
                                        <tr>
                                            <th class="ps-4 py-3">ID</th>
                                            <th class="py-3">Destination</th>
                                            <th class="py-3">Travel Date</th>
                                            <th class="py-3">Requested On</th>
                                            <th class="py-3">Message Snippet</th>
                                            <th class="pe-4 py-3 text-end">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($my_bookings as $booking): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold text-primary">#<?php echo $booking['inquiry_id']; ?></td>
                                                <td>
                                                    <span class="fw-bold" style="color: var(--primary-blue);">
                                                        <?php echo htmlspecialchars($booking['destination_name']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $booking['travel_date'] ? $booking['travel_date']->format('M d, Y') : '<span class="text-muted">Flexible</span>'; ?></td>
                                                <td class="text-muted small"><?php echo $booking['inquiry_date'] ? $booking['inquiry_date']->format('Y-m-d') : 'N/A'; ?></td>
                                                <td class="text-muted">
                                                    <small>
                                                        <?php echo htmlspecialchars(substr($booking['message'], 0, 50)) . '...'; ?>
                                                    </small>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    <span class="badge rounded-pill bg-success-subtle text-success px-3">In Review</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                        <img src="img/empty_bookings.png" alt="No bookings" style="width: 150px; opacity: 0.5;" class="mb-4">
                        <h3 class="text-muted">No inquiries found</h3>
                        <p class="mb-4">It looks like you haven't started your journey yet.</p>
                        <a href="destinations.php" class="btn btn-warning btn-lg shadow-sm">Explore Destinations</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0 small">© 2025 Bookit. Tracking your world wonders.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>