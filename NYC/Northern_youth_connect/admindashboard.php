<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: admin-login.html');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin-styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Admin Dashboard</h1>

        <!-- Form to update homepage content -->
        <form action="update-content.php" method="POST" enctype="multipart/form-data">
            <h2>Update Homepage Content</h2>
            <textarea name="hero_text" placeholder="Update Hero Section Text" rows="4" required></textarea>

            <h3>Upload Hero Image</h3>
            <input type="file" name="hero_image" required>

            <button type="submit">Update</button>
        </form>

        <!-- Form to update About Us content -->
        <form action="update-content.php" method="POST" enctype="multipart/form-data">
            <h2>Update About Us Section</h2>
            <textarea name="about_text" placeholder="Update About Us Text" rows="6" required></textarea>

            <h3>Upload About Us Image</h3>
            <input type="file" name="about_image">

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>

