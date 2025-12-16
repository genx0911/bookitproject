<?php
include 'header.php'; 

$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = ["Database" => "DLSUD", "Uid" => "", "PWD" => ""]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { die("Connection Error: " . print_r(sqlsrv_errors(), true)); } 

$sql_select = "SELECT dest_id, name, description, main_photo_url, price_guide FROM travel_destinations ORDER BY dest_id";
$stmt_select = sqlsrv_query($conn, $sql_select);

if ($stmt_select === false) { sqlsrv_close($conn); die("Retrieval Failed: " . print_r(sqlsrv_errors(), true)); }

$destinations = [];
while ($row = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC)) { $destinations[] = $row; }
sqlsrv_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Destinations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .card-img-top { height: 250px; object-fit: cover; }
        .card-text-summary { max-height: 4.5em; overflow: hidden; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <main class="container my-5">
        <h1 class="text-center mb-5 text-primary">Explore All Destinations</h1>
        <div class="row g-4">
            <?php if (count($destinations) > 0): ?>
                <?php foreach ($destinations as $dest): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo htmlspecialchars($dest['main_photo_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($dest['name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($dest['name']); ?></h5>
                                <p class="card-text small text-muted card-text-summary flex-grow-1">
                                    <?php echo htmlspecialchars(substr($dest['description'], 0, 100)) . '...'; ?>
                                </p>
                                <p class="fw-bold text-success">Starting from $<?php echo number_format($dest['price_guide'], 2); ?></p>
                                <a href="destination_detail.php?id=<?php echo $dest['dest_id']; ?>" class="btn btn-primary mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center"><p class="lead text-danger">No destinations found in the database. Please ensure you ran the INSERT SQL commands.</p></div>
            <?php endif; ?>
        </div>
    </main>
    <footer class="bg-dark text-white text-center py-3 mt-5"><div class="container"><p class="mb-0">© 2025 Bookit. All rights reserved.</p></div></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>