<?php
include 'header.php'; 

$serverName = "GENRECH-LEGION5\SQLEXPRESS"; 
$connectionOptions = ["Database" => "DLSUD", "Uid" => "", "PWD" => ""]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { die("Connection Error: " . print_r(sqlsrv_errors(), true)); } 

$sql = "SELECT TOP 3 dest_id, name, description, main_photo_url, price_guide FROM travel_destinations";
$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <section class="hero-section d-flex flex-column justify-content-center align-items-center" 
             style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('img/coverphotowebsite.jpg'); min-height: 500px; background-size: cover; background-position: center; background-attachment: fixed;">
        
        <div class="container text-center">
            <h1 class="display-2 mb-3 text-white">Adventure Awaits You.</h1>
            <p class="lead mb-5 text-white mx-auto" style="max-width: 700px;">
                Discover the world's wonders with our expertly curated tours and personalized itineraries.
            </p>
            <a href="destinations.php" class="btn btn-warning btn-lg px-5 py-3 shadow-lg rounded-pill">
                EXPLORE DESTINATIONS
            </a>
        </div>
    </section>

    <main class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="display-5">Featured Destinations</h2>
            <div class="mx-auto" style="height: 4px; width: 80px; background-color: #e67e22; margin-top: 15px;"></div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card destination-card h-100 border-0 shadow-sm">
                        <div class="overflow-hidden" style="height: 250px;">
                            <img src="<?php echo htmlspecialchars($row['main_photo_url']); ?>" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        </div>
                        <div class="card-body p-4 text-center">
                            <h4 class="card-title mb-3"><?php echo htmlspecialchars($row['name']); ?></h4>
                            <p class="card-text text-muted mb-4">
                                <?php 
                                    $desc = htmlspecialchars($row['description']);
                                    echo (strlen($desc) > 90) ? substr($desc, 0, 90) . '...' : $desc; 
                                ?>
                            </p>
                            <div class="d-grid">
                                <a href="destination_detail.php?id=<?php echo $row['dest_id']; ?>" class="btn btn-outline-primary rounded-pill">View Destination</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-5 mt-5">
        <div class="container">
            <p class="mb-2">© 2025 Bookit. All rights reserved.</p>
            <div class="small text-white-50">
                <a href="#" class="text-white-50 text-decoration-none mx-2">Privacy Policy</a> | 
                <a href="#" class="text-white-50 text-decoration-none mx-2">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>