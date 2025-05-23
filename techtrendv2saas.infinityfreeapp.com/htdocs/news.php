<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>News | TechTrend Innovations</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <?php include 'navbar.php'; ?>

  <header>
    <div class="container">
      <h1>Company News</h1>
      <p>Stay informed about the latest updates, product releases, and announcements from TechTrend Innovations.</p>
    </div>
  </header>

  <main class="container">
    <?php
    $filename = 'news.txt';
    
    if (file_exists($filename)) {
      $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
      foreach ($lines as $line) {
        $parts = explode('|', $line);
        $title   = isset($parts[0]) ? trim($parts[0]) : '';
        $date    = isset($parts[1]) ? trim($parts[1]) : '';
        $summary = isset($parts[2]) ? trim($parts[2]) : '';
        $link    = isset($parts[3]) ? trim($parts[3]) : '#';

        echo "<section class='card news-item'>
                <h2><i class='fas fa-bullhorn'></i> $title</h2>
                <p class='news-date'>Published on $date</p>
                <p>$summary</p>
                <p><a href='$link' class='btn'>Read More</a></p>
              </section>";
      }
    } else {
      echo '<p>No news available at the moment.</p>';
    }
    ?>
  </main>

  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>TechTrend Innovations</h3>
          <p>Delivering cutting-edge solutions since 2025.</p>
        </div>
        <div class="footer-section">
          <h3>Quick Links</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="news.php">News</a></li>
            <li><a href="contacts.php">Contacts</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h3>Contact Us</h3>
          <p><i class="fas fa-map-marker-alt"></i> 123 Tech Street, Innovation City</p>
          <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
          <p><i class="fas fa-envelope"></i> info@techtrendinnovations.com</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 TechTrend Innovations. All rights reserved.</p>
      </div>
    </div>
  </footer>
</body>
</html>
