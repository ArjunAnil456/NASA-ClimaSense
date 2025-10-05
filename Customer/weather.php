<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$apiKey = 'f7679717e49c58bfa47b4ee3bce304e3'; // Your OpenWeatherMap API key
$city = isset($_GET['city']) ? $_GET['city'] : 'London';

// 1️⃣ Current Weather API
$apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";
$response = @file_get_contents($apiUrl);
$data = json_decode($response, true);

if (!$data || !isset($data['coord'])) {
    die("<p style='text-align:center;font-family:sans-serif;margin-top:30px;color:red;'>❌ City not found or API error. Try again.</p>");
}

// Extract coordinates for forecast
$lat = $data['coord']['lat'];
$lon = $data['coord']['lon'];

// 2️⃣ 8-Day Forecast API
$forecastUrl = "https://api.openweathermap.org/data/2.5/onecall?lat={$lat}&lon={$lon}&exclude=minutely,hourly,alerts&appid={$apiKey}&units=metric";
$forecastResponse = @file_get_contents($forecastUrl);
$forecastData = json_decode($forecastResponse, true);

// Time & location
$timestamp = isset($data['dt']) ? $data['dt'] : time();
$timezoneOffset = isset($data['timezone']) ? $data['timezone'] : 0;
$localTime = gmdate("Y-m-d H:i:s", $timestamp + $timezoneOffset);
$location = isset($data['name']) ? $data['name'] : $city;

// Handle custom date & time selection
$selectedDate = isset($_GET['date']) ? $_GET['date'] : '';
$selectedTime = isset($_GET['time']) ? $_GET['time'] : '';
if ($selectedDate && $selectedTime) {
    $selectedDateTimeStr = $selectedDate . ' ' . $selectedTime;
    $displayDateTime = date("l, F j, Y - H:i", strtotime($selectedDateTimeStr));
} else {
    $displayDateTime = gmdate("l, F j, Y - H:i", $timestamp + $timezoneOffset);
}

// Current Weather values
$weather = isset($data['weather'][0]['description']) ? $data['weather'][0]['description'] : 'No data';
$temp = isset($data['main']['temp']) ? $data['main']['temp'] : 'No data';
$humidity = isset($data['main']['humidity']) ? $data['main']['humidity'] : 'No data';
$wind = isset($data['wind']['speed']) ? $data['wind']['speed'] : 'No data';

// Precipitation
if (isset($data['rain']['1h'])) {
    $precipitation = $data['rain']['1h'];
} elseif (isset($data['rain']['3h'])) {
    $precipitation = $data['rain']['3h'];
} else {
    $precipitation = 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>NASA CLIMASENSE - Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { margin: 0; background: #f4f8fb; font-family: Arial, sans-serif; }
        header {
            background: linear-gradient(135deg, #004f6e, #007b9e);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h2 { margin: 0; font-size: 20px; }
        header a.logout {
            color: white;
            text-decoration: none;
            background: #d62828;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
        }
        .info-bar {
            background: #eaf0f7;
            text-align: center;
            padding: 10px;
            color: #004f6e;
            font-weight: 600;
        }
        .container { max-width: 1100px; margin: 20px auto; padding: 20px; text-align: center; }
        h1 { margin-top: 0; color: #004f6e; }
        ul.weather-list { list-style: none; padding: 0; font-size: 1.1em; }
        ul.weather-list li { margin: 5px 0; }
        form { margin: 20px 0; display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
        input[type=text], input[type=date], input[type=time] { padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        input[type=submit] { padding: 8px 14px; border: none; background: #004f6e; color: white; border-radius: 5px; }
        input[type=submit]:hover { background: #007b9e; cursor: pointer; }
        .chart-group { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 30px; }
        .chart-box { flex: 1; min-width: 220px; max-width: 250px; }
        .chart-title { font-weight: 600; margin-bottom: 8px; color: #004f6e; }
        canvas { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); height: 180px !important; }
        table.forecast-table { width: 100%; border-collapse: collapse; margin-top: 40px; background: white; }
        table.forecast-table th, table.forecast-table td { padding: 10px; border: 1px solid #ddd; font-size: 0.95em; }
        table.forecast-table th { background: #eaf0f7; color: #004f6e; }
        table.forecast-table tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>

<header>
    <h2>🚀 NASA CLIMASENSE - Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
    <a href="logout.php" class="logout">Logout</a>
</header>

<!-- 🕓 Info Bar: Location + Date/Time -->
<div class="info-bar">
    📍 <?php echo htmlspecialchars($location); ?> &nbsp; | &nbsp; 🗓 <?php echo $displayDateTime; ?>
</div>

<div class="container">
    <h1>🌦 Weather Dashboard for <?php echo htmlspecialchars($location); ?></h1>

    <!-- ✅ City + Date/Time Selection Form -->
    <form method="get">
        <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="Enter city" required>
        <input type="date" name="date" value="<?php echo htmlspecialchars($selectedDate); ?>">
        <input type="time" name="time" value="<?php echo htmlspecialchars($selectedTime); ?>">
        <input type="submit" value="Update">
    </form>

    <ul class="weather-list">
        <li>🕒 Local Time: <?php echo $localTime; ?></li>
        <li>🌤 Weather: <?php echo ucfirst($weather); ?></li>
        <li>🌡 Temperature: <?php echo $temp; ?> °C</li>
        <li>💧 Humidity: <?php echo $humidity; ?> %</li>
        <li>🌬 Wind Speed: <?php echo $wind; ?> m/s</li>
        <li>🌧 Precipitation: <?php echo $precipitation; ?> mm</li>
    </ul>

    <div class="chart-group">
        <div class="chart-box">
            <div class="chart-title">Temperature (°C)</div>
            <canvas id="tempChart"></canvas>
        </div>
        <div class="chart-box">
            <div class="chart-title">Humidity (%)</div>
            <canvas id="humidityChart"></canvas>
        </div>
        <div class="chart-box">
            <div class="chart-title">Wind Speed (m/s)</div>
            <canvas id="windChart"></canvas>
        </div>
        <div class="chart-box">
            <div class="chart-title">Precipitation (mm)</div>
            <canvas id="rainChart"></canvas>
        </div>
    </div>

    <?php if (isset($forecastData['daily'])): ?>
    <h2 style="margin-top:40px;color:#004f6e;">📅 8-Day Weather Forecast</h2>
    <table class="forecast-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Condition</th>
                <th>Temp (°C)</th>
                <th>Humidity (%)</th>
                <th>Rain (mm)</th>
                <th>Wind (m/s)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach (array_slice($forecastData['daily'], 0, 8) as $day): ?>
            <?php
            $date = gmdate("Y-m-d", $day['dt'] + $forecastData['timezone_offset']);
            $desc = ucfirst($day['weather'][0]['description']);
            $tempDay = $day['temp']['day'];
            $hum = $day['humidity'];
            $rain = isset($day['rain']) ? $day['rain'] : 0;
            $windSpd = $day['wind_speed'];
            ?>
            <tr>
                <td><?php echo $date; ?></td>
                <td><?php echo $desc; ?></td>
                <td><?php echo round($tempDay, 1); ?></td>
                <td><?php echo $hum; ?></td>
                <td><?php echo $rain; ?></td>
                <td><?php echo $windSpd; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>
    new Chart(document.getElementById('tempChart').getContext('2d'), {
        type: 'bar',
        data: { labels: ['Temperature'], datasets: [{ data: [<?php echo is_numeric($temp) ? $temp : 0; ?>], backgroundColor: '#1e90ff' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 50 } } }
    });

    new Chart(document.getElementById('humidityChart').getContext('2d'), {
        type: 'bar',
        data: { labels: ['Humidity'], datasets: [{ data: [<?php echo is_numeric($humidity) ? $humidity : 0; ?>], backgroundColor: '#90ee90' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 100 } } }
    });

    new Chart(document.getElementById('windChart').getContext('2d'), {
        type: 'bar',
        data: { labels: ['Wind'], datasets: [{ data: [<?php echo is_numeric($wind) ? $wind : 0; ?>], backgroundColor: '#ffd700' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 30 } } }
    });

    new Chart(document.getElementById('rainChart').getContext('2d'), {
        type: 'bar',
        data: { labels: ['Rain'], datasets: [{ data: [<?php echo is_numeric($precipitation) ? $precipitation : 0; ?>], backgroundColor: '#00bfff' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 50 } } }
    });
</script>
</body>
</html>

















