<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Solutions | DataSphere Analytics</title>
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
      background-color: rgba(255, 255, 255, 0.1);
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
  
  <!-- Services Hero Section -->
  <div class="services-hero">
    <div class="container">
      <h1>Enterprise Data Solutions</h1>
      <p>Transforming your data into actionable intelligence with our comprehensive suite of data analytics solutions and services.</p>
    </div>
  </div>
  
  <!-- Data Analytics Services -->
  <section class="services-section" id="analytics">
    <div class="container">
      <div class="service-category-title">
        <h2>Advanced Analytics</h2>
        <p>Turn your data into powerful insights with our comprehensive analytics solutions</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-chart-line service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Predictive Analytics</h3>
            <p class="service-description">Leverage historical data to forecast future trends, identify opportunities, and mitigate risks with our advanced predictive modeling solutions.</p>
            <a href="#predictive" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-chart-bar service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Business Intelligence</h3>
            <p class="service-description">Transform raw data into interactive dashboards and reports that provide real-time insights for informed decision-making.</p>
            <a href="#bi" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-brain service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Machine Learning</h3>
            <p class="service-description">Implement ML algorithms to uncover patterns, recognize anomalies, and automate complex analytical tasks for improved efficiency and accuracy.</p>
            <a href="#ml" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
      
      <!-- Predictive Analytics Details -->
      <div class="service-details" id="predictive">
        <div class="service-details-content">
          <h3>Advanced Predictive Analytics</h3>
          <p>Our predictive analytics solutions enable you to extract valuable insights from historical data to forecast future trends with remarkable accuracy. By identifying patterns and correlations that might otherwise go unnoticed, our advanced algorithms help you make proactive decisions, optimize operations, and stay ahead of market changes.</p>
          
          <div class="service-features">
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Time series forecasting and trend analysis</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Risk assessment and mitigation modeling</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Customer behavior prediction and segmentation</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Demand forecasting and inventory optimization</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Customized statistical models tailored to your industry</div>
            </div>
          </div>
        </div>
        <div class="service-details-image">
          <img src="images/services/predictive-analytics.jpg" alt="Predictive Analytics Dashboard">
        </div>
      </div>
    </div>
  </section>
  
  <!-- Data Integration Solutions -->
  <section class="services-section" id="integration">
    <div class="container">
      <div class="service-category-title">
        <h2>Data Integration</h2>
        <p>Connect, transform, and unify data from any source to create a comprehensive data ecosystem</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-project-diagram service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">ETL Solutions</h3>
            <p class="service-description">Extract, transform, and load data from multiple sources into a unified format for seamless analysis and reporting.</p>
            <a href="#etl" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-database service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Data Warehousing</h3>
            <p class="service-description">Design and implement scalable data warehouse solutions that centralize your enterprise data for optimal analysis and access.</p>
            <a href="#warehouse" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-sync-alt service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Real-time Data Streaming</h3>
            <p class="service-description">Implement real-time data pipelines for immediate insights and rapid response to changing business conditions.</p>
            <a href="#streaming" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
      
      <!-- ETL Solutions Details -->
      <div class="service-details" id="etl">
        <div class="service-details-content">
          <h3>Enterprise ETL Solutions</h3>
          <p>Our Enterprise ETL (Extract, Transform, Load) solutions enable seamless data integration across your organization, breaking down data silos and creating a unified view of your business information. We design custom ETL pipelines that accommodate diverse data sources, complex transformations, and high-volume data movement with exceptional reliability and performance.</p>
          
          <div class="service-features">
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Support for structured, semi-structured, and unstructured data sources</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Custom data transformation logic and business rules implementation</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Data quality validation and cleansing procedures</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Incremental data loading and change data capture capabilities</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Comprehensive logging and monitoring for data pipeline health</div>
            </div>
          </div>
        </div>
        <div class="service-details-image">
          <img src="images/services/data-integration.jpg" alt="Data Integration Architecture">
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
  
  <!-- Data Visualization -->
  <section class="services-section" id="visualization">
    <div class="container">
      <div class="service-category-title">
        <h2>Data Visualization</h2>
        <p>Transform complex data into intuitive visual insights that drive better decision-making</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-chart-pie service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Interactive Dashboards</h3>
            <p class="service-description">Create dynamic, interactive dashboards that provide real-time visibility into your key business metrics and performance indicators.</p>
            <a href="#dashboards" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-eye service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Advanced Visualizations</h3>
            <p class="service-description">Leverage cutting-edge visualization techniques to uncover hidden patterns and relationships in complex datasets.</p>
            <a href="#advanced-viz" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-file-alt service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Automated Reporting</h3>
            <p class="service-description">Implement automated reporting systems that deliver customized insights to stakeholders across your organization.</p>
            <a href="#reporting" class="btn btn-small">Learn More</a>
          </div>
        </div>
      </div>
      
      <!-- Dashboard Details -->
      <div class="service-details" id="dashboards">
        <div class="service-details-content">
          <h3>Interactive Business Dashboards</h3>
          <p>Our interactive dashboard solutions transform your complex data into clear, actionable visual insights. We design and develop custom dashboards that provide a comprehensive view of your business performance, enabling faster, more informed decision-making at all levels of your organization.</p>
          
          <div class="service-features">
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Real-time data visualization with dynamic filtering capabilities</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Customizable KPI tracking and alert configurations</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Multi-device compatibility for desktop and mobile access</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Role-based access control for secure information sharing</div>
            </div>
            <div class="feature-item">
              <div class="feature-icon"><i class="fas fa-check"></i></div>
              <div class="feature-text">Drill-down functionality for detailed data exploration</div>
            </div>
          </div>
        </div>
        <div class="service-details-image">
          <img src="images/services/data-dashboard.jpg" alt="Interactive Business Dashboard">
        </div>
      </div>
    </div>
  </section>
  
  <!-- AI & Machine Learning Section -->
  <section class="services-section" id="ai">
    <div class="container">
      <div class="service-category-title">
        <h2>AI & Machine Learning</h2>
        <p>Harness the power of artificial intelligence to drive innovation and automation</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-robot service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">AI Model Development</h3>
            <p class="service-description">Custom AI model development to solve complex business problems with advanced algorithms and machine learning techniques.</p>
            <a href="#ai-models" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-comments service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Natural Language Processing</h3>
            <p class="service-description">Implement NLP solutions to analyze text data, extract insights from documents, and enhance customer interactions.</p>
            <a href="#nlp" class="btn btn-small">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-icon-wrap">
            <i class="fas fa-cogs service-icon"></i>
          </div>
          <div class="service-content">
            <h3 class="service-title">Process Automation</h3>
            <p class="service-description">Leverage AI to automate complex business processes, improving efficiency and reducing operational costs.</p>
            <a href="#automation" class="btn btn-small">Learn More</a>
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
        <p>Success stories from enterprises that transformed their data strategy with DataSphere</p>
      </div>
      
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">DataSphere Analytics transformed our approach to data. Their predictive analytics solution helped us reduce inventory costs by 23% while improving product availability. Their team's expertise in data modeling and visualization provided insights we never knew were possible.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="images/testimonials/client1.jpg" alt="Sarah Chen">
            </div>
            <div class="testimonial-info">
              <h4>Sarah Chen</h4>
              <span class="testimonial-company">CIO, Global Retail Solutions</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">The data integration platform from DataSphere Analytics allowed us to consolidate data from 14 different systems into a single source of truth. Their ETL solution handles our complex data requirements flawlessly, and their dashboard reporting has become essential for our executive team.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="images/testimonials/client2.jpg" alt="Michael Rodriguez">
            </div>
            <div class="testimonial-info">
              <h4>Michael Rodriguez</h4>
              <span class="testimonial-company">VP of Technology, FinServ Global</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-quote"><i class="fas fa-quote-right"></i></div>
          <p class="testimonial-content">DataSphere's machine learning solution identified patterns in our patient data that our team had missed for years. This insight led to a new treatment protocol that improved outcomes by 32%. Their expertise in healthcare analytics is unmatched in the industry.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">
              <img src="images/testimonials/client3.jpg" alt="Dr. Jennifer Williams">
            </div>
            <div class="testimonial-info">
              <h4>Dr. Jennifer Williams</h4>
              <span class="testimonial-company">Director of Research, MediTech Innovations</span>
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
        <h2>Ready to Unleash the Power of Your Data?</h2>
        <p>Partner with DataSphere Analytics to transform your data into strategic business intelligence that drives growth and innovation.</p>
        <div class="cta-buttons">
          <a href="contact_sales.php" class="cta-btn cta-btn-primary"><i class="fas fa-paper-plane"></i> Schedule a Consultation</a>
          <a href="products.php" class="cta-btn cta-btn-secondary"><i class="fas fa-chart-line"></i> Explore Our Solutions</a>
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