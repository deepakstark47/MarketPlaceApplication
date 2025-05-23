<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About | TechTrend Innovations</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* About page specific styles */
    .about-hero {
      padding: 80px 0;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
      color: white;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .about-hero::before {
      content: '';
      position: absolute;
      top: -10%;
      right: -10%;
      width: 500px;
      height: 500px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 50%;
      z-index: 0;
    }
    
    .about-hero .container {
      position: relative;
      z-index: 1;
      max-width: 800px;
    }
    
    .about-hero h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
      color: white;
      font-weight: 700;
    }
    
    .about-hero p {
      font-size: 1.2rem;
      margin-bottom: 0;
      opacity: 0.9;
      color: white;
    }
    
    .about-section {
      padding: 80px 0;
    }
    
    .about-section:nth-child(even) {
      background-color: var(--light-color);
    }
    
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
      align-items: center;
    }
    
    .about-content h2 {
      font-size: 2rem;
      margin-bottom: 30px;
      color: var(--primary-color);
      position: relative;
      padding-bottom: 15px;
    }
    
    .about-content h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: var(--secondary-color);
    }
    
    .about-content p {
      margin-bottom: 20px;
      color: var(--text-color);
      font-size: 1.05rem;
      line-height: 1.7;
    }
    
    .about-image {
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow-lg);
    }
    
    .about-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.5s ease;
    }
    
    .about-image:hover img {
      transform: scale(1.05);
    }
    
    /* Timeline styles */
    .timeline {
      position: relative;
      max-width: 800px;
      margin: 60px auto;
      padding: 20px 0;
    }
    
    .timeline::before {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 3px;
      background-color: var(--primary-color-light);
      transform: translateX(-50%);
    }
    
    .timeline-item {
      position: relative;
      margin-bottom: 40px;
      width: 100%;
    }
    
    .timeline-item:nth-child(odd) {
      padding-right: calc(50% + 30px);
      text-align: right;
    }
    
    .timeline-item:nth-child(even) {
      padding-left: calc(50% + 30px);
    }
    
    .timeline-dot {
      position: absolute;
      top: 0;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: var(--secondary-color);
      box-shadow: var(--shadow-md);
      left: 50%;
      transform: translateX(-50%);
      z-index: 1;
    }
    
    .timeline-date {
      position: absolute;
      top: 0;
      color: var(--primary-color);
      font-weight: 600;
    }
    
    .timeline-item:nth-child(odd) .timeline-date {
      right: 55%;
    }
    
    .timeline-item:nth-child(even) .timeline-date {
      left: 55%;
    }
    
    .timeline-content {
      background-color: white;
      border-radius: var(--border-radius);
      padding: 20px;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
    }
    
    .timeline-content:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .timeline-content h3 {
      margin-top: 0;
      color: var(--primary-color);
      font-size: 1.3rem;
    }
    
    .timeline-content p {
      margin-bottom: 0;
      color: var(--text-color-light);
    }
    
    /* Team section */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }
    
    .team-card {
      background-color: white;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
    }
    
    .team-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .team-image {
      height: 250px;
      background-size: cover;
      background-position: center;
      position: relative;
    }
    
    .team-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 50%);
      opacity: 0;
      transition: var(--transition);
    }
    
    .team-card:hover .team-overlay {
      opacity: 1;
    }
    
    .team-social {
      position: absolute;
      bottom: 20px;
      left: 0;
      right: 0;
      display: flex;
      justify-content: center;
      gap: 15px;
    }
    
    .team-social a {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background-color: white;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    
    .team-social a:hover {
      background-color: var(--secondary-color);
      color: white;
      transform: translateY(-3px);
    }
    
    .team-info {
      padding: 20px;
      text-align: center;
    }
    
    .team-info h3 {
      margin-top: 0;
      margin-bottom: 5px;
      color: var(--primary-color);
      font-size: 1.2rem;
    }
    
    .team-position {
      color: var(--secondary-color);
      font-weight: 500;
      margin-bottom: 15px;
      display: block;
    }
    
    .team-bio {
      color: var(--text-color-light);
      font-size: 0.9rem;
      line-height: 1.6;
    }
    
    /* Responsive styles */
    @media (max-width: 992px) {
      .about-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .about-image {
        order: -1;
      }
      
      .timeline::before {
        left: 30px;
      }
      
      .timeline-item {
        padding-left: 80px !important;
        padding-right: 0 !important;
        text-align: left !important;
      }
      
      .timeline-dot {
        left: 30px;
        transform: none;
      }
      
      .timeline-date {
        position: relative;
        top: -25px;
        left: 0 !important;
        right: auto !important;
        display: inline-block;
        margin-bottom: 10px;
      }
    }
    
    @media (max-width: 768px) {
      .about-hero h1 {
        font-size: 2.2rem;
      }
      
      .about-content h2 {
        font-size: 1.8rem;
      }
      
      .team-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      }
    }
    
    @media (max-width: 576px) {
      .team-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <section class="about-hero">
    <div class="container">
      <h1>About TechTrend Innovations</h1>
      <p>Pioneering the future of technology with innovative solutions and a dedicated team of experts.</p>
    </div>
  </section>
  
  <section class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-content">
          <h2>Our Story</h2>
          <p>TechTrend Innovations was founded in 2025 with a vision to revolutionize how businesses leverage technology. What started as a small team of passionate developers has grown into a leading technology company serving clients worldwide.</p>
          <p>We combine technical expertise with creative thinking to deliver solutions that exceed expectations and drive real business growth for our clients. Our commitment to innovation and excellence has earned us a reputation as a trusted technology partner for businesses of all sizes.</p>
          <p>Today, we continue to push the boundaries of what's possible, developing cutting-edge software solutions that help our clients stay ahead in an increasingly digital world.</p>
        </div>
        <div class="about-image">
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="TechTrend Team Collaboration">
        </div>
      </div>
    </div>
  </section>
  
  <section class="about-section">
    <div class="container">
      <div class="section-title">
        <h2>Our Journey</h2>
        <p>The key milestones that have shaped our company's growth and success</p>
      </div>
      
      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-date">2025</div>
          <div class="timeline-content">
            <h3>Company Founded</h3>
            <p>TechTrend Innovations was established with a small team of 5 developers focused on custom software solutions.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-date">2026</div>
          <div class="timeline-content">
            <h3>First Major Client</h3>
            <p>Secured our first enterprise client and expanded our team to 15 employees to support growing demand.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-date">2027</div>
          <div class="timeline-content">
            <h3>Product Launch</h3>
            <p>Launched our first proprietary software product, expanding from service-based to product-based offerings.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-date">2028</div>
          <div class="timeline-content">
            <h3>International Expansion</h3>
            <p>Opened our first international office and began serving clients across North America, Europe, and Asia.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-date">Present</div>
          <div class="timeline-content">
            <h3>Industry Leadership</h3>
            <p>Recognized as an industry leader with a team of 50+ experts and a portfolio of innovative solutions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <section class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-content">
          <h2>Our Mission & Values</h2>
          <p>Our mission is to empower businesses through innovative technology solutions that solve complex problems and create new opportunities for growth.</p>
          <p>We believe in responsible innovation – creating technology that not only serves business needs but also contributes positively to society and the environment.</p>
          <h3>Core Values</h3>
          <ul>
            <li><strong>Innovation Excellence:</strong> We continuously push the boundaries of what's possible.</li>
            <li><strong>Client Partnership:</strong> We build lasting relationships based on trust and mutual success.</li>
            <li><strong>Technical Expertise:</strong> We maintain the highest standards of technical excellence.</li>
            <li><strong>Ethical Practices:</strong> We conduct business with integrity and transparency.</li>
            <li><strong>Collaborative Spirit:</strong> We foster collaboration and diversity of thought.</li>
          </ul>
        </div>
        <div class="about-image">
          <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="TechTrend Mission">
        </div>
      </div>
    </div>
  </section>
  
  <section class="about-section">
    <div class="container">
      <div class="section-title">
        <h2>Meet Our Leadership Team</h2>
        <p>The visionaries and experts driving our company's success</p>
      </div>
      
      <div class="team-grid">
        <div class="team-card">
          <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=400&q=80');">
            <div class="team-overlay">
              <div class="team-social">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fas fa-envelope"></i></a>
              </div>
            </div>
          </div>
          <div class="team-info">
            <h3>Ravindranath</h3>
            <span class="team-position">Founder & CEO</span>
            <p class="team-bio">With over 15 years of experience in software development and strategic leadership, Ravindranath leads our company vision and growth strategy.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=400&q=80');">
            <div class="team-overlay">
              <div class="team-social">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fas fa-envelope"></i></a>
              </div>
            </div>
          </div>
          <div class="team-info">
            <h3>Sarah Johnson</h3>
            <span class="team-position">CTO</span>
            <p class="team-bio">Sarah brings deep technical expertise and innovative thinking to lead our technology strategy and development teams.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=400&q=80');">
            <div class="team-overlay">
              <div class="team-social">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fas fa-envelope"></i></a>
              </div>
            </div>
          </div>
          <div class="team-info">
            <h3>David Chen</h3>
            <span class="team-position">COO</span>
            <p class="team-bio">David oversees our day-to-day operations, ensuring we deliver exceptional service while scaling effectively.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=400&q=80');">
            <div class="team-overlay">
              <div class="team-social">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fas fa-envelope"></i></a>
              </div>
            </div>
          </div>
          <div class="team-info">
            <h3>Maya Patel</h3>
            <span class="team-position">Head of Product</span>
            <p class="team-bio">Maya leads our product strategy and development, focusing on creating solutions that address real client needs.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <?php include 'footer.php'; ?>
  
  <script>
    // Add animation classes to elements when they come into view
    document.addEventListener('DOMContentLoaded', function() {
      const animateElements = document.querySelectorAll('.about-grid, .timeline-item, .team-card, .section-title');
      
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('fade-in');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1
      });
      
      animateElements.forEach(element => {
        observer.observe(element);
      });
    });
  </script>
</body>
</html>