<?php
include 'header.php'; 
$serverName = "GENRECH-LEGION5\SQLEXPRESS"; 
$connectionOptions = [ 
    "Database" => "DLSUD", 
    "Uid" => "",   
    "PWD" => "" 
]; 

$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) {
    die("Connection Error: " . print_r(sqlsrv_errors(), true));
} 


$dest_id = $_GET['id'] ?? die("Error: Destination ID not specified.");


$sql_select = "SELECT dest_id, name, description, main_photo_url, price_guide, city_name_for_api, currency_code
               FROM travel_destinations 
               WHERE dest_id = " . $dest_id;

$stmt_select = sqlsrv_query($conn, $sql_select);
$destination = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC);

if (!$destination) {
    sqlsrv_close($conn);
    die("Destination not found.");
}

sqlsrv_close($conn);

$dest_name = htmlspecialchars($destination['name']);
$dest_desc = htmlspecialchars($destination['description']);
$photo_url = htmlspecialchars($destination['main_photo_url']);
$price = number_format($destination['price_guide'], 2);
$city_for_api = htmlspecialchars($destination['city_name_for_api']); 


$API_KEY = "f2a676074b2f3bcc8164c94a"; 
$API_URL = "https://v6.exchangerate-api.com/v6/" . $API_KEY . "/latest/"; 
$result_message = "";


$base_currency = "PHP"; 
$target_currency = htmlspecialchars($destination['currency_code'] ?? 'USD'); 
$amount = 1000.00; 


$currencies = ['PHP', 'USD', 'EUR', 'JPY', 'CAD', 'AUD', 'SGD', 'HKD', 'THB', 'INR'];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['convert_local'])) {
    
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
    $base_currency = htmlspecialchars($_POST['base_currency']);
    $target_currency = htmlspecialchars($_POST['target_currency']);

    if ($amount === false || $amount <= 0) {
        $result_message = "<div class='alert alert-danger mt-3'>Please enter a valid amount.</div>";
    } else {
        $request_url = $API_URL . $base_currency; 

        
        $ch = curl_init($request_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code != 200 || $response === FALSE) {
            $result_message = "<div class='alert alert-danger mt-3'>Error: Failed to connect to currency service.</div>";
        } else {
            $data = json_decode($response, true);

            if (isset($data['conversion_rates'][$target_currency])) {
                $rate = $data['conversion_rates'][$target_currency];
                $converted_amount = $amount * $rate;
                
                $result_message = "<div class='alert alert-success mt-3'>";
                $result_message .= "Current Rate: 1 " . $base_currency . " = " . number_format($rate, 4) . " " . $target_currency . ".<br>";
                $result_message .= "<strong>" . number_format($amount, 2) . " " . $base_currency . " is equal to " . number_format($converted_amount, 2) . " " . $target_currency . "</strong>.";
                $result_message .= "</div>";

            } else {
                $result_message = "<div class='alert alert-warning mt-3'>Invalid currency code or API error.</div>";
            }
        }
    }
}

$display_amount = ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['convert_local'])) ? $amount : 1000.00;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore <?php echo $dest_name; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .hero-img-detail {
            height: 400px;
            object-fit: cover;
            border-radius: 8px;
        }
        .weather-info {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    
    <main class="container my-5">
        <div class="row">
            
            <div class="col-lg-8">
                <h1 class="display-4 text-primary mb-4"><?php echo $dest_name; ?></h1>
                
                <img src="<?php echo $photo_url; ?>" class="img-fluid hero-img-detail w-100 mb-4 shadow" alt="<?php echo $dest_name; ?>">
                
                <p class="lead text-muted"><?php echo $dest_desc; ?></p>
                
                <h3 class="mt-5 text-success">Price Guide: $<?php echo $price; ?></h3>
                
                <a href="book_inquiry.php" class="btn btn-warning btn-lg mt-3">Book This Adventure Now</a>
            </div>

            <div class="col-lg-4 mt-5 mt-lg-0">
                
                <div class="card p-4 shadow">
                    <h4 class="card-title text-info">Current Weather in <?php echo $city_for_api; ?></h4>
                    
                    <input type="hidden" id="destination-city" value="<?php echo $city_for_api; ?>"> 

                    <div id="weather-output">
                        <div class="weather-info">
                            <span id="weather-icon"><div class="spinner-border spinner-border-sm me-2" role="status"></div> Loading...</span>
                            <div class="ms-3">
                                <h5 class="mb-0">Temp: <span id="weather-temp" class="fw-bold">--</span></h5>
                                <p class="text-muted mb-0"><span id="weather-desc">Fetching data...</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card p-4 shadow mt-4">
                    <h4 class="card-title">Location Map</h4>
                    <iframe 
                        width="100%" 
                        height="250" 
                        frameborder="0" 
                        style="border:0" 
                        src="https://maps.google.com/maps?q=<?php echo urlencode($city_for_api); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed" 
                        allowfullscreen>
                    </iframe>
                </div>
                
                <div class="card p-4 shadow mt-4 border-success">
                    <h4 class="card-title text-success">💸 Currency Converter</h4>
                    <p class="small text-muted">Convert your currency to the destination's currency (<?php echo $target_currency; ?>).</p>
                    
                    <?php echo $result_message;  ?>

                    <form method="POST" action="destination_detail.php?id=<?php echo $dest_id; ?>">
                        <input type="hidden" name="convert_local" value="1">
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label small">Amount to Convert (e.g., PHP)</label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="<?php echo htmlspecialchars($display_amount); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="base_currency" class="form-label small">Convert **FROM** (Your Currency)</label>
                            <select class="form-select" id="base_currency" name="base_currency" required>
                                <?php foreach ($currencies as $curr): ?>
                                    <option value="<?php echo $curr; ?>" <?php echo ($curr == $base_currency) ? 'selected' : ''; ?>>
                                        <?php echo $curr; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="target_currency" class="form-label small">Convert **TO** (Destination Currency)</label>
                            <select class="form-select" id="target_currency" name="target_currency" required>
                                <?php foreach ($currencies as $curr): ?>
                                    <option value="<?php echo $curr; ?>" <?php echo ($curr == $target_currency) ? 'selected' : ''; ?>>
                                        <?php echo $curr; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 mt-2">Check Exchange</button>
                    </form>

                </div>
            </div>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const city = document.getElementById('destination-city').value;
            
         
            const API_KEY = '4080628cf4fb6646e31554e83f980856'; 
            const URL = `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&appid=${API_KEY}`;

            fetch(URL)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('City weather data not found or API key invalid');
                    }
                    return response.json();
                })
                .then(data => {
                    const temp = data.main.temp;
                    const description = data.weather[0].description;
                    const iconCode = data.weather[0].icon;

                    document.getElementById('weather-temp').textContent = `${temp}°C`;
                    document.getElementById('weather-desc').textContent = description.charAt(0).toUpperCase() + description.slice(1);
                    document.getElementById('weather-icon').innerHTML = `<img src="http://openweathermap.org/img/w/${iconCode}.png" alt="Weather Icon">`;
                })
                .catch(error => {
                    console.error('API Error:', error);
                    document.getElementById('weather-output').innerHTML = '<p class="text-danger">Weather data unavailable. Please check your API key.</p>';
                });
        });
    </script>
</body>
</html>