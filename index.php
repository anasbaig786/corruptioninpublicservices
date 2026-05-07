<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stop Corruption - Public Service Integrity</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <h1>StopCorruption</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Affected Services</a></li>
                <li><a href="precautions.php">Precautions</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h2>Corruption in Public Services</h2>
            <h3>Reducing Trust in Institutions</h3>
            <p>Corruption undermines the very foundation of democratic institutions and erodes public trust. Join us in fighting against corruption in public services.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Report Corruption</a>
            <?php else: ?>
                <a href="corruption.php" class="btn">Report Corruption</a>
            <?php endif; ?>
        </div>

        <div class="stats">
            <h3>Impact of Corruption</h3>
            <div class="stat-grid">
                <div class="stat-card">
                    <h4>65%</h4>
                    <p>Citizens believe corruption has increased</p>
                </div>
                <div class="stat-card">
                    <h4>70%</h4>
                    <p>Loss of trust in government institutions</p>
                </div>
                <div class="stat-card">
                    <h4>$2.6T</h4>
                    <p>Annual global cost of corruption</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>