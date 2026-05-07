<?php
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM corruption_reports WHERE user_id='$user_id' ORDER BY created_at DESC";
$reports = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stop Corruption</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <h1>StopCorruption</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="corruption.php">Report</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="precautions.php">Precautions</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
        
        <div class="dashboard-stats">
            <div class="stat-box">
                <h3>Total Reports</h3>
                <p><?php echo mysqli_num_rows($reports); ?></p>
            </div>
        </div>

        <h3>Your Reports</h3>
        <div class="reports-list">
            <?php if(mysqli_num_rows($reports) > 0): ?>
                <table>
                    <thead>
                        <tr><th>Title</th><th>Department</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php while($report = mysqli_fetch_assoc($reports)): ?>
                        <tr>
                            <td><?php echo $report['title']; ?></td>
                            <td><?php echo $report['department']; ?></td>
                            <td><span class="status-<?php echo $report['status']; ?>"><?php echo $report['status']; ?></span></td>
                            <td><?php echo $report['created_at']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No reports yet. <a href="corruption.php">Submit your first report</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>