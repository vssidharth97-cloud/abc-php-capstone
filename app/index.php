<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
echo "<h1>ABC Technologies - PHP App</h1>";
if ($conn->connect_error) {
    echo "<p style='color:red'>DB connection FAILED: " . htmlspecialchars($conn->connect_error) . "</p>";
    exit;
}
echo "<p style='color:green'>Connected to MySQL at " . htmlspecialchars(getenv('DB_HOST')) . "</p>";
$conn->query("CREATE TABLE IF NOT EXISTS visits (id INT AUTO_INCREMENT PRIMARY KEY, ts TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$conn->query("INSERT INTO visits () VALUES ()");
$r = $conn->query("SELECT COUNT(*) c FROM visits")->fetch_assoc();
echo "<p>Total visits stored in DB: <b>{$r['c']}</b></p>";
echo "<p>Served by pod: " . gethostname() . "</p>";
