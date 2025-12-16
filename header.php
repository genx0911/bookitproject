<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = $_SESSION['logged_in'] ?? false;
$user_name = $_SESSION['complete_name'] ?? '';


$current_page = basename($_SERVER['PHP_SELF']); 
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">

<header>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"> Bookit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'destinations.php') ? 'active' : ''; ?>" href="destinations.php">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'book_inquiry.php') ? 'active' : ''; ?>" href="book_inquiry.php">Book Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>

                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <span class="navbar-text text-white-50 small me-3">Welcome, <strong class="text-white"><?php echo htmlspecialchars($user_name); ?></strong></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'my_bookings.php') ? 'active' : ''; ?>" href="my_bookings.php">My Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-danger ms-2" href="logout.php" style="border-radius: 20px; padding: 5px 15px;">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="register.html">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-warning ms-2 shadow-sm" href="login.php">Login</a> 
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>