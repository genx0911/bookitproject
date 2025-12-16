<?php

$serverName = "GENRECH-LEGION5\\SQLEXPRESS"; 
$connectionOptions = [ "Database" => "DLSUD", "Uid" => "", "PWD" => "" ]; 
$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { die("Connection Error: " . print_r(sqlsrv_errors(), true)); } 

$sql_select = "SELECT i.inquiry_id, i.full_name, i.email, i.travel_date, i.message, t.name AS destination_name, i.inquiry_date
               FROM user_inquiries i
               JOIN travel_destinations t ON i.dest_id = t.dest_id
               ORDER BY i.inquiry_date DESC";

$stmt_select = sqlsrv_query($conn, $sql_select);
$inquiries = [];
if ($stmt_select !== false) {
    while ($row = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC)) { $inquiries[] = $row; }
}
sqlsrv_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Travel Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #1a3c5e;">
            <div class="container">
                <a class="navbar-brand fw-bold" href="admin_inquiries.php">🔒 Admin Dashboard</a>
                <div class="ms-auto">
                    <a class="btn btn-sm btn-outline-light rounded-pill px-3" href="index.php">View Live Site</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0">Customer Inquiries</h2>
            <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
                <div class="alert alert-success py-2 px-4 mb-0 rounded-pill">Inquiry Deleted Successfully!</div>
            <?php endif; ?>
        </div>
        
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Customer</th>
                            <th>Destination</th>
                            <th>Dates</th>
                            <th>Message</th>
                            <th class="pe-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($inquiries) > 0): ?>
                            <?php foreach ($inquiries as $inquiry): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">#<?php echo $inquiry['inquiry_id']; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($inquiry['full_name']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($inquiry['email']); ?></div>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info px-3 rounded-pill"><?php echo htmlspecialchars($inquiry['destination_name']); ?></span></td>
                                    <td class="small">
                                        Travel: <?php echo $inquiry['travel_date'] ? $inquiry['travel_date']->format('Y-m-d') : 'N/A'; ?><br>
                                        <span class="text-muted">Requested: <?php echo $inquiry['inquiry_date'] ? $inquiry['inquiry_date']->format('Y-m-d') : 'N/A'; ?></span>
                                    </td>
                                    <td class="text-muted italic"><small>"<?php echo htmlspecialchars(substr($inquiry['message'], 0, 30)) . '...'; ?>"</small></td>
                                    <td class="pe-4 text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="admin_edit.php?id=<?php echo $inquiry['inquiry_id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                                            
                                            <form method="POST" action="admin_delete.php" onsubmit="return confirm('Permanently delete this inquiry?');">
                                                <input type="hidden" name="id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">No inquiries found in the database.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>