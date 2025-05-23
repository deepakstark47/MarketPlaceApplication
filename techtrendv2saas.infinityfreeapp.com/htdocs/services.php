<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | TechTrend Innovations</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* Services page specific styles */
    .services-hero {
      padding: 80px 0;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
      color: white;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .services-hero::before {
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
    
    .services-hero .container {
      position: relative;
      z-index: 1;
      max-width: 800px;
    }
    
    .services-hero h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
      color: white;
      font-weight: 700;
    }
    
    .services-hero p {
      font-size: 1.2rem;
      margin-bottom: 0;
      opacity: 0.9;
      color: white;
    }
    
    .services-section {
      padding: 80px 0;
    }
    
    .services-section:nth-child(even) {
      background-color: var(--light-color);
    }
    
    .service-category-title {
      text-align: center;
      margin-bottom: 50px;
    }
    
    .service-category-title h2 {
      font-size: 2.2rem;
      color: var(--primary-color);
      margin-bottom: 15px;
      font-weight: 700;
      position: relative;
      display: inline-block;
      padding-bottom: 15px;
    }
    
    .service-category-title h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 80px;
      height: 3px;
      background-color: var(--secondary-color);
      transform: translateX(-50%);
    }
    
    .service-category-title p {
      max-width: 700px;
      margin: 0 auto;
      color: var(--text-color-light);
      font-size: 1.1rem;
    }
    
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }
    
    .service-card {
      background-color: white;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
      height: 100%;
      display: flex;
      flex-direction: column;
      position: relative;
      z-index: 1;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .service-icon-wrap {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background-color: var(--primary-color-light);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 30px auto 20px;
      position: relative;
      z-index: 1;
      transition: var(--transition);
    }
    
    .service-card:hover .service-icon-wrap {
      background-color: var(--primary-color);
    }
    
    .service-icon {
      font-size: 32px;
      color: var(--primary-color);
      transition: var(--transition);
    }
    
    .service-card:hover .service-icon {
      color: white;
    }
    
    .service-content {
      padding: 0 25px 25px;
      text-align: center;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    
    .service-title {
      font-size: 1.3rem;
      margin-bottom: 15px;
      color: var(--primary-color);
      font-weight: 600;
    }
    
    .service-description {
      color: var(--text-color-light);
      margin-bottom: 20px;
      flex-grow: 1;
    }
    
    /* Service details section */
    .service-details {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
      align-items: center;
      margin: 60px 0;
    }
    
    .service-details:nth-child(even) {
      grid-template-columns: 1fr 1fr;
    }
    
    .service-details:nth-child(odd) .service-details-image {
      order: -1;
    }
    
    .service-details-content h3 {
      font-size: 1.8rem;
      margin-bottom: 20px;
      color: var(--primary-color);
      position: relative;
      padding-bottom: 15px;
    }
    
    .service-details-content h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: var(--secondary-color);
    }
    
    .service-details-content p {
      margin-bottom: 20px;
      color: var(--text-color);
      font-size: 1.05rem;
      line-height: 1.7;
    }
    
    .service-features {
      margin-top: 20px;
    }
    
    .feature-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 15px;
    }
    
    .feature-icon {
      width: 24px;
      height: 24px;
      background-color: var(--secondary-color-light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      flex-shrink: 0;
    }
    
    .feature-icon i {
      font-size: 12px;
      color: var(--secondary-color);
    }
    
    .feature-text {
      font-size: 1rem;
      line-height: 1.5;
      color: var(--text-color);
    }
    
    .service-details-image {
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow-lg);
    }
    
    .service-details-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.5s ease;
    }
    
    .service-details-image:hover img {
      transform: scale(1.05);
    }
    
    /* Testimonials section */
    .testimonials-section {
      padding: 80px 0;
      background-color: var(--primary-color-light);
    }
    
    .testimonials-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }
    
    .testimonial-card {
      background-color: white;
      border-radius: var(--border-radius);
      padding: 30px;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
      position: relative;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .testimonial-quote {
      font-size: 3rem;
      color: var(--primary-color-light);
      position: absolute;
      top: 20px;
      right: 30px;
      opacity: 0.5;
    }
    
    .testimonial-content {
      font-style: italic;
      color: var(--text-color);
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
    }
    
    .testimonial-author {
      display: flex;
      align-items: center;
    }
    
    .testimonial-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      margin-right: 15px;
    }
    
    .testimonial-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .testimonial-info h4 {
      margin: 0;
      color: var(--primary-color);
      font-size: 1.1rem;
    }
    
    .testimonial-company {
      color: var(--text-color-light);
      font-size: 0.9rem;
    }
    
    /* CTA section */
    .cta-section {
      padding: 80px 0;
      background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-color-dark) 100%);
      color: white;
      text-align: center;
    }
    
    .cta-content {
      max-width: 800px;
      margin: 0 auto;
    }
    
    .cta-content h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      color: white;
    }
    
    .cta-content p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      color: rgba(255, 255, 255, 0.9);
    }
    
    .cta-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }
    
    .cta-btn {
      padding: 15px 30px;
      border-radius: var(--border-radius);
      font-size: 1.1rem;
      font-weight: 600;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
    }
    
    .cta-btn-primary {
      background-color: white;
      color: var(--secondary-color);
      border: 2px solid white;
    }
    
    .cta-btn-primary:hover {
      background-color: transparent;
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .cta-btn-secondary {
      background-color: transparent;
      color: white;
      border: 2px solid white;
    }
    
    .cta-btn-secondary:hover {
      background-color: transparent;
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .cta-btn-tertiary {
      background-color: #ffc107;
      color: #333;
      border: 2px solid #ffc107;
    }
    
    .cta-btn-tertiary:hover {
      background-color: rgba(255, 193, 7, 0.2);
      color: white;
      border-color: #ffc107;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .cta-btn i {
      margin-right: 10px;
    }
    
    /* Responsive styles */
    @media (max-width: 992px) {
      .service-details {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .service-details:nth-child(odd) .service-details-image {
        order: 0;
      }
    }
    
    @media (max-width: 768px) {
      .services-hero h1 {
        font-size: 2.2rem;
      }
      
      .services-grid {
        grid-template-columns: 1fr;
      }
      
      .service-category-title h2 {
        font-size: 1.8rem;
      }
      
      .testimonials-grid {
        grid-template-columns: 1fr;
      }
      
      .cta-content h2 {
        font-size: 2rem;
      }
      
      .cta-buttons {
        flex-direction: column;
      }
      
      .cta-btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <section class="services-hero">
    <div class="container">
      <h1>Our Services</h1>
      <p>Innovative solutions tailored to drive your business forward in the digital age</p>
    </div>
  </section>
  
  <!-- Software Development Services -->
  <section class="services-section">
    <div class="container">
      <div class="service-category-title">
        <h2>Software Development</h2>
        <p>We create custom software solutions tailored to your unique business needs, using the latest technologies and following industry best practices.</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-mobile-alt service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Mobile Development</h3>
            <p class="service-description">Native iOS and Android applications that deliver exceptional user experiences on all devices.</p>
            <a href="#mobile-dev-details" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-globe service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Web Development</h3>
            <p class="service-description">Responsive websites and web applications that work flawlessly across all devices and browsers.</p>
            <a href="#web-dev-details" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-desktop service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Desktop Applications</h3>
            <p class="service-description">Powerful desktop software for Windows, macOS, and Linux platforms with intuitive interfaces.</p>
            <a href="#desktop-dev-details" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
      
      <!-- Mobile Development Details -->
      <div class="service-details" id="mobile-dev-details">
        <div class="service-details-content">
          <h3>Mobile Application Development</h3>
          <p>Our mobile development team creates stunning, high-performance applications for iOS and Android platforms. Whether you need a native app for maximum performance or a cross-platform solution for broader reach, we deliver intuitive, feature-rich mobile experiences that engage users and drive your business objectives.</p>
          
          <div class="service-features">
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Native iOS and Android development using Swift, Objective-C, Kotlin, and Java</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Cross-platform solutions with React Native and Flutter for cost-effective deployment</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Intuitive UI/UX design optimized for mobile interaction patterns</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Offline functionality and data synchronization capabilities</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">App Store and Google Play submission assistance</div>
            </div>
          </div>
        </div>
        <div class="service-details-image">
          <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Mobile Development">
        </div>
      </div>
    </div>
  </section>
  
  <!-- Cloud Services -->
  <section class="services-section">
    <div class="container">
      <div class="service-category-title">
        <h2>Cloud Services</h2>
        <p>Leverage the power of cloud computing with our comprehensive suite of cloud services and solutions.</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-server service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Cloud Migration</h3>
            <p class="service-description">Seamlessly transition your existing systems to the cloud for improved scalability and cost efficiency.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-database service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Cloud Infrastructure</h3>
            <p class="service-description">Design and implementation of secure, scalable cloud infrastructure on AWS, Azure, or Google Cloud.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-sync service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">DevOps</h3>
            <p class="service-description">Streamline your development processes with our comprehensive DevOps services and automation.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
      
      <!-- Cloud Infrastructure Details -->
      <div class="service-details">
        <div class="service-details-content">
          <h3>Enterprise Cloud Solutions</h3>
          <p>Our Enterprise Cloud Solutions provide a robust, scalable, and secure cloud infrastructure tailored to your business needs. Whether you're migrating existing systems or building new applications, our platform offers the flexibility and reliability you need to drive your business forward in the digital age.</p>
          
          <div class="service-features">
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Multi-cloud and hybrid cloud architecture design</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Infrastructure as Code (IaC) implementation with Terraform and CloudFormation</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Multi-zone redundancy for 99.9% uptime guarantee</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Enterprise-grade security with data encryption at rest and in transit</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">24/7 monitoring and support with proactive issue resolution</div>
            </div>
          </div>
        </div>
        <div class="service-details-image">
          <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Cloud Infrastructure">
        </div>
      </div>
    </div>
  </section>
  
  <!-- Cybersecurity Services -->
  <section class="services-section">
    <div class="container">
      <div class="service-category-title">
        <h2>Cybersecurity</h2>
        <p>Protect your digital assets with our comprehensive cybersecurity services and solutions.</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-lock service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Security Audits</h3>
            <p class="service-description">Comprehensive assessment of your systems to identify and address security vulnerabilities before they can be exploited.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-user-shield service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Identity Management</h3>
            <p class="service-description">Implement robust identity and access management solutions to protect sensitive data and control resource access.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-bug service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Penetration Testing</h3>
            <p class="service-description">Simulate real-world cyber attacks to identify vulnerabilities before they can be exploited by malicious actors.</p>
            <a href="#" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- Testimonials Section -->
  <section class="testimonials-section">
    <div class="container">
      <div class="section-title">
        <h2>What Our Clients Say</h2>
        <p>Hear from businesses that have transformed with our services</p>
      </div>
      
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">TechTrend Innovations delivered a mobile app that exceeded our expectations. Their team was responsive, professional, and truly understood our business needs. The app has significantly improved our customer engagement.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" alt="John Smith">
            </div>
            <div class="testimonial-info">
              <h4>John Smith</h4>
              <span class="testimonial-company">CEO, Global Retail Inc.</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">The cloud migration service from TechTrend Innovations transformed our IT infrastructure. We've seen a 40% reduction in costs and significant improvements in performance and reliability.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" alt="Sarah Johnson">
            </div>
            <div class="testimonial-info">
              <h4>Sarah Johnson</h4>
              <span class="testimonial-company">CTO, Finance Solutions</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">Their cybersecurity team identified vulnerabilities we weren't aware of and implemented robust solutions to protect our sensitive data. We now have peace of mind knowing our systems are secure.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" alt="Michael Chen">
            </div>
            <div class="testimonial-info">
              <h4>Michael Chen</h4>
              <span class="testimonial-company">CISO, HealthTech Innovations</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-content">
        <h2>Ready to Transform Your Business?</h2>
        <p>Let's discuss how our technology solutions can help your business thrive in the digital age.</p>
        <div class="cta-buttons">
          <a href="contacts.php" class="cta-btn cta-btn-primary"><i class="fas fa-paper-plane"></i> Contact Us</a>
          <a href="products.php" class="cta-btn cta-btn-secondary"><i class="fas fa-th"></i> Browse Products</a>
          <a href="company_top_products.php" class="cta-btn cta-btn-tertiary"><i class="fas fa-trophy"></i> View Top 5 Products</a>
        </div>
      </div>
    </div>
  </section>
  
  <?php include 'footer.php'; ?>
  
  <script>
    // Add animation classes to elements when they come into view
    document.addEventListener('DOMContentLoaded', function() {
      const animateElements = document.querySelectorAll('.service-card, .service-details, .testimonial-card, .section-title, .service-category-title');
      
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