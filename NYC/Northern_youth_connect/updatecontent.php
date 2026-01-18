<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Connect to MySQL database
    $conn = new mysqli('localhost', 'root', '', 'nyc_website');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Handling text content updates
    if (isset($_POST['hero_text'])) {
        $hero_text = $conn->real_escape_string($_POST['hero_text']);

        // Update hero section text
        $sql = "UPDATE content SET value='$hero_text' WHERE section='hero_text'";
        $conn->query($sql);
    }

    if (isset($_POST['about_text'])) {
        $about_text = $conn->real_escape_string($_POST['about_text']);

        // Update about section text
        $sql = "UPDATE content SET value='$about_text' WHERE section='about_text'";
        $conn->query($sql);
    }

    // Handling image uploads
    if (isset($_FILES['hero_image'])) {
        $hero_image = $_FILES['hero_image']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($hero_image);
        move_uploaded_file($_FILES['hero_image']['tmp_name'], $target_file);

        // Update hero section image
        $sql = "UPDATE content SET value='$target_file' WHERE section='hero_image'";
        $conn->query($sql);
    }

    if (isset($_FILES['about_image'])) {
        $about_image = $_FILES['about_image']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($about_image);
        move_uploaded_file($_FILES['about_image']['tmp_name'], $target_file);

        // Update about section image
        $sql = "UPDATE content SET value='$target_file' WHERE section='about_image'";
        $conn->query($sql);
    }

    // Redirect to dashboard after update
    header('Location: admin-dashboard.php');
}
?>

