<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1 class="text-center mb-4 text-primary">Login to My Account</h1>
                
                <?php
                    
                    if (isset($_GET['status']) && $_GET['status'] == 'success') {
                        echo '<div class="alert alert-success text-center">Registration successful! Please login.</div>';
                    } elseif (isset($_GET['error'])) {
                        echo '<div class="alert alert-danger text-center">Login failed. Invalid credentials or error occurred.</div>';
                    }
                ?>

                <form action="login_process.php" method="POST" class="p-4 shadow-sm bg-light rounded">
                    <div class="mb-3">
                        <label for="username" class="form-label">Email Address (Username)</label>
                        <input type="email" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mt-3">Login</button>
                    <p class="text-center mt-3">Need an account? <a href="register.html">Register now</a></p> </form>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>