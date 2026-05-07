<?php
include 'db.php';

$query = "SELECT * FROM affected_services ORDER BY impact_level DESC";
$services = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Affected by Corruption - Stop Corruption</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav><?php // Navigation same as index ?></nav>
    <div class="container">
        <h2>Public Services Affected by Corruption</h2>
        <div class="services-grid">
            <?php while($service = mysqli_fetch_assoc($services)): ?>
                <div class="service-card">
                    <h3><?php echo $service['service_name']; ?></h3>
                    <p><?php echo $service['description']; ?></p>
                    <span class="impact-<?php echo $service['impact_level']; ?>">
                        Impact: <?php echo $service['impact_level']; ?>
                    </span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>