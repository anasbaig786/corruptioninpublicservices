<?php
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $incident_date = mysqli_real_escape_string($conn, $_POST['incident_date']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    
    $query = "INSERT INTO corruption_reports (user_id, title, department, description, incident_date, location) 
              VALUES ('$user_id', '$title', '$department', '$description', '$incident_date', '$location')";
    
    if(mysqli_query($conn, $query)) {
        $success = "Report submitted successfully!";
    } else {
        $error = "Error submitting report: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Corruption - Stop Corruption</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav><?php // Same navigation as dashboard ?></nav>
    <div class="container">
        <div class="report-form">
            <h2>Report Corruption Case</h2>
            <?php if($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="title" placeholder="Report Title" required>
                <input type="text" name="department" placeholder="Department/Agency" required>
                <textarea name="description" placeholder="Detailed Description of Corruption" rows="5" required></textarea>
                <input type="date" name="incident_date" required>
                <input type="text" name="location" placeholder="Location of Incident" required>
                <button type="submit">Submit Report</button>
            </form>
        </div>
    </div>
</body>
</html>