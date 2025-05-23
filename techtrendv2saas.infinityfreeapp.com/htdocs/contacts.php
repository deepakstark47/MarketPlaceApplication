<?php
// OPTIONAL: turn on error display during development
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacts | TechTrend Innovations</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <header>
    <div class="container">
      <h1>Contact Us</h1>
      <p>Get in touch with our team for inquiries, support, or to discuss your project.</p>
    </div>
  </header>
  
  <main class="container">
    <!-- Card: Our Offices -->
    <div class="card">
      <h2><i class="fas fa-address-card"></i> Our Offices</h2>
      
      <table>
        <tr>
          <th>Office</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Address</th>
        </tr>
        <?php
        // Read lines from 'contacts.txt'
        $filename = 'contacts.txt';
        if (file_exists($filename)) {
            // FILE_IGNORE_NEW_LINES removes trailing newlines from each line
            $lines = file($filename, FILE_IGNORE_NEW_LINES);
            foreach ($lines as $line) {
                // Expected format: Office, Phone, Email, Address
                $parts = explode(',', $line);

                // Safely extract each part, trimming whitespace
                $office  = isset($parts[0]) ? trim($parts[0]) : 'N/A';
                $phone   = isset($parts[1]) ? trim($parts[1]) : 'N/A';
                $email   = isset($parts[2]) ? trim($parts[2]) : 'N/A';
                $address = isset($parts[3]) ? trim($parts[3]) : 'Not specified';

                echo "<tr>
                        <td><strong>$office</strong></td>
                        <td><i class='fas fa-phone'></i> $phone</td>
                        <td><i class='fas fa-envelope'></i> $email</td>
                        <td><i class='fas fa-map-marker-alt'></i> $address</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Contacts file not found.</td></tr>";
        }
        ?>
      </table>
    </div>
    
    <!-- Card: Send Us a Message -->
    <div class="card">
      <h2><i class="fas fa-paper-plane"></i> Send Us a Message</h2>
      <form action="#" method="post" class="contact-form">
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" required>
        </div>
        
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        
        <button type="submit" class="btn">Send Message</button>
      </form>
    </div>
    
    <!-- Card: Business Hours -->
    <div class="card">
      <h2><i class="fas fa-clock"></i> Business Hours</h2>
      <table>
        <tr>
          <th>Day</th>
          <th>Hours</th>
        </tr>
        <tr>
          <td>Monday - Friday</td>
          <td>9:00 AM - 6:00 PM</td>
        </tr>
        <tr>
          <td>Saturday</td>
          <td>10:00 AM - 4:00 PM</td>
        </tr>
        <tr>
          <td>Sunday</td>
          <td>Closed</td>
        </tr>
      </table>
    </div>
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
  
  <!-- Inline styles (you can move these to an external CSS file if you wish) -->
  <style>
    /* Basic color variables */
    :root {
      --primary-color: #3498db;
      --secondary-color: #2ecc71;
      --text-color: #333;
      --background-color: #f9f9f9;
    }
    
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: var(--background-color);
      color: var(--text-color);
    }
    
    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    header {
      background-color: var(--primary-color);
      color: #fff;
      padding: 2rem 0;
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .card {
      background-color: #fff;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }
    
    table, th, td {
      border: 1px solid #ddd;
    }
    
    th, td {
      padding: 12px;
      text-align: left;
    }
    
    th {
      background-color: #f2f2f2;
    }
    
    .contact-form {
      max-width: 800px;
      margin: 0 auto;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: 500;
    }
    
    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-family: inherit;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
      border-color: var(--primary-color);
      outline: none;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    }
    
    .btn {
      background-color: var(--primary-color);
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 1rem;
      transition: background-color 0.3s ease;
    }
    
    .btn:hover {
      background-color: #2980b9;
    }
    
    footer {
      background-color: #333;
      color: #fff;
      padding: 2rem 0;
      margin-top: 2rem;
    }
    
    .footer-content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
    }
    
    .footer-section {
      flex: 1 1 200px;
      margin: 0 1rem 1rem 0;
    }
    
    .footer-section h3 {
      margin-bottom: 1rem;
    }
    
    .footer-section ul {
      list-style: none;
      padding: 0;
    }
    
    .footer-section ul li {
      margin-bottom: 0.5rem;
    }
    
    .footer-section ul li a {
      color: #fff;
      text-decoration: none;
    }
    
    .footer-bottom {
      margin-top: 2rem;
      text-align: center;
      font-size: 0.9rem;
      color: #ccc;
    }
  </style>
</body>
</html>
