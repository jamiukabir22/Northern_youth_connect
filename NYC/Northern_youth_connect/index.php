<?php
// Connect to MySQL database
$conn = new mysqli('localhost', 'root', '', 'nyc_website');

// Fetch content
$hero_text = $conn->query("SELECT value FROM content WHERE section='hero_text'")->fetch_assoc()['value'];
$hero_image = $conn->query("SELECT value FROM content WHERE section='hero_image'")->fetch_assoc()['value'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Northern Youth Connect</title>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero" style="background-image: url('<?php echo $hero_image; ?>');">
        <h2><?php echo $hero_text; ?></h2>
    </section>

    <!-- About Section -->
    <?php
    $about_text = $conn->query("SELECT value FROM content WHERE section='about_text'")->fetch_assoc()['value'];
    $about_image = $conn->query("SELECT value FROM content WHERE section='about_image'")->fetch_assoc()['value'];
    ?>
    <section class="about">
        <h2>About Us</h2>
        <p><?php echo $about_text; ?></p>
        <img src="<?php echo $about_image; ?>" alt="About Image">
    </section>
</body>
</html>

