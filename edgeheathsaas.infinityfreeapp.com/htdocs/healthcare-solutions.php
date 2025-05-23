<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare Solutions | FutureEdge Health</title>
    <meta name="description" content="Discover FutureEdge Health's innovative healthcare technology solutions including AI diagnostics, remote monitoring, telemedicine, and genomics platforms.">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Healthcare Solutions Page Specific Styles */
        .healthcare-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, #004080 100%);
            color: white;
            padding: 100px 0 120px;
            position: relative;
            overflow: hidden;
        }
        
        .healthcare-hero::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 500px;
            height: 500px;
            background: url('images/dna-pattern.png'), rgba(0, 204, 153, 0.1);
            background-blend-mode: overlay;
            border-radius: 50%;
            z-index: 0;
            animation: pulse 15s infinite alternate;
        }
        
        .healthcare-hero::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background-color: rgba(255, 51, 102, 0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .healthcare-hero .container {
            position: relative;
            z-index: 1;
        }
        
        .healthcare-hero h1 {
            font-size: 3rem;
            margin-bottom: 25px;
            color: white;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }
        
        .healthcare-hero h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        
        .healthcare-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.7;
        }
        
        .healthcare-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }
        
        .healthcare-stat {
            flex: 1;
            min-width: 180px;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .healthcare-stat:hover {
            transform: translateY(-10px);
            background-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .healthcare-stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }
        
        .healthcare-stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .solution-section {
            padding: 100px 0;
            position: relative;
        }
        
        .solution-section:nth-child(even) {
            background-color: var(--light-color);
        }
        
        .solution-section.diagnostics {
            margin-top: -50px;
        }
        
        .solution-card {
            background-color: white;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .solution-content {
            padding: 50px;
        }
        
        .solution-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }
        
        .solution-grid.reverse {
            direction: rtl;
        }
        
        .solution-grid.reverse .solution-text {
            direction: ltr;
        }
        
        .solution-badge {
            display: inline-block;
            background-color: var(--secondary-color-light);
            color: var(--secondary-color);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .solution-title {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.3;
        }
        
        .solution-description {
            font-size: 1.1rem;
            color: var(--text-color);
            margin-bottom: 30px;
            line-height: 1.7;
        }
        
        .solution-features {
            margin-bottom: 30px;
        }
        
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .feature-icon {
            margin-right: 15px;
            color: var(--secondary-color);
            font-size: 1.2rem;
            background-color: var(--secondary-color-light);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .solution-image img {
            width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
        }
        
        .solution-cta {
            display: inline-block;
            background-color: var(--primary-color);
            color: white;
            padding: 15px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-top: 20px;
            box-shadow: 0 10px 20px rgba(0, 102, 204, 0.15);
        }
        
        .solution-cta:hover {
            background-color: var(--primary-color-dark);
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0, 102, 204, 0.2);
            color: white;
        }
        
        /* Testimonials Section */
        .testimonials-section {
            background-color: white;
            padding: 100px 0;
        }
        
        .testimonials-heading {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .testimonials-heading h2 {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 15px;
            display: inline-block;
        }
        
        .testimonials-heading h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        
        .testimonials-heading p {
            max-width: 700px;
            margin: 0 auto;
            color: var(--text-color-light);
            font-size: 1.1rem;
        }
        
        .testimonials-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .testimonial-card {
            background-color: white;
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            padding: 30px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0, 102, 204, 0.1);
        }
        
        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }
        
        .testimonial-content {
            position: relative;
            padding-top: 30px;
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .testimonial-content::before {
            content: '\201C';
            font-size: 80px;
            color: var(--primary-color-light);
            position: absolute;
            top: -20px;
            left: -10px;
            font-family: Georgia, serif;
            opacity: 0.8;
        }
        
        .testimonial-content p {
            font-size: 1.05rem;
            line-height: 1.7;
            color: var(--text-color);
            position: relative;
            z-index: 1;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            margin-top: auto;
        }
        
        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
        }
        
        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .author-info h4 {
            margin: 0 0 5px;
            font-size: 1.1rem;
            color: var(--primary-color);
        }
        
        .author-info p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-color-light);
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta-content h2 {
            font-size: 2.2rem;
            color: white;
            margin-bottom: 20px;
        }
        
        .cta-content p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            line-height: 1.7;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .cta-btn {
            padding: 15px 30px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .cta-btn-primary {
            background-color: var(--secondary-color);
            color: white;
            box-shadow: 0 10px 20px rgba(0, 204, 153, 0.2);
        }
        
        .cta-btn-primary:hover {
            background-color: var(--secondary-color-dark);
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0, 204, 153, 0.3);
            color: white;
        }
        
        .cta-btn-secondary {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid white;
        }
        
        .cta-btn-secondary:hover {
            background-color: white;
            color: var(--primary-color);
            transform: translateY(-5px);
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.7;
            }
            100% {
                transform: scale(1);
                opacity: 0.5;
            }
        }
        
        @media (max-width: 992px) {
            .solution-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .solution-content {
                padding: 30px;
            }
            
            .solution-title {
                font-size: 1.8rem;
            }
            
            .healthcare-hero h1 {
                font-size: 2.2rem;
            }
            
            .testimonials-container {
                grid-template-columns: 1fr;
                max-width: 500px;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Healthcare Hero Section -->
    <section class="healthcare-hero">
        <div class="container">
            <h1>Transforming Healthcare Through Technology</h1>
            <p>FutureEdge Health develops cutting-edge medical technology solutions that enable healthcare providers to deliver better patient outcomes, streamline operations, and stay at the forefront of medical innovation.</p>
            <div class="healthcare-stats">
                <div class="healthcare-stat">
                    <div class="healthcare-stat-value">97%</div>
                    <div class="healthcare-stat-label">Diagnostic Accuracy</div>
                </div>
                <div class="healthcare-stat">
                    <div class="healthcare-stat-value">35%</div>
                    <div class="healthcare-stat-label">Reduced Readmissions</div>
                </div>
                <div class="healthcare-stat">
                    <div class="healthcare-stat-value">3,500+</div>
                    <div class="healthcare-stat-label">Healthcare Providers</div>
                </div>
                <div class="healthcare-stat">
                    <div class="healthcare-stat-value">40%</div>
                    <div class="healthcare-stat-label">Faster Diagnoses</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- AI Diagnostics Section -->
    <section id="diagnostics" class="solution-section diagnostics">
        <div class="container">
            <div class="solution-card">
                <div class="solution-content">
                    <div class="solution-grid">
                        <div class="solution-text">
                            <div class="solution-badge">AI Diagnostics</div>
                            <h2 class="solution-title">Advanced AI-Powered Medical Diagnostics</h2>
                            <p class="solution-description">Our AI diagnostic tools analyze medical images with unprecedented accuracy, helping radiologists and physicians identify patterns and anomalies that might be missed by the human eye alone.</p>
                            
                            <div class="solution-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Analyzes X-rays, CT scans, MRIs, and pathology slides with 97% accuracy</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Reduces diagnostic time by up to 40%, enabling faster treatment</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Integrates seamlessly with existing PACS and EHR systems</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Provides detailed visualization tools for enhanced clinical decision support</div>
                                </div>
                            </div>
                            
                            <a href="contact_sales.php?solution=diagnostics" class="solution-cta">Request a Demo</a>
                        </div>
                        
                        <div class="solution-image">
                            <img src="images/ai-diagnostics.jpg" alt="AI-powered medical diagnostics platform" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Remote Patient Monitoring Section -->
    <section id="monitoring" class="solution-section">
        <div class="container">
            <div class="solution-card">
                <div class="solution-content">
                    <div class="solution-grid reverse">
                        <div class="solution-text">
                            <div class="solution-badge">Remote Monitoring</div>
                            <h2 class="solution-title">Continuous Remote Patient Monitoring</h2>
                            <p class="solution-description">Our integrated remote monitoring platform enables healthcare providers to track patient vital signs and health metrics in real-time, identifying potential issues before they become critical and reducing hospital readmissions.</p>
                            
                            <div class="solution-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Monitors vital signs, medication adherence, and activity levels remotely</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Utilizes wearable devices and smart home sensors for comprehensive data collection</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Provides automated alerts and AI-driven insights for proactive care management</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Reduces hospital readmissions by up to 35% through early intervention</div>
                                </div>
                            </div>
                            
                            <a href="contact_sales.php?solution=monitoring" class="solution-cta">Learn More</a>
                        </div>
                        
                        <div class="solution-image">
                            <img src="images/remote-monitoring.jpg" alt="Remote patient monitoring platform" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Telemedicine Section -->
    <section id="telemedicine" class="solution-section">
        <div class="container">
            <div class="solution-card">
                <div class="solution-content">
                    <div class="solution-grid">
                        <div class="solution-text">
                            <div class="solution-badge">Telemedicine</div>
                            <h2 class="solution-title">Secure, HIPAA-Compliant Telemedicine Platform</h2>
                            <p class="solution-description">Our telemedicine platform enables high-quality virtual care, connecting patients and providers seamlessly through any device. Deliver exceptional care experiences while reducing costs and expanding access to services.</p>
                            
                            <div class="solution-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>High-definition video with crystal clear audio for quality consultations</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Secure messaging, file sharing, and digital prescription capabilities</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>AI-assisted clinical documentation that reduces administrative burden</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Seamless EHR integration and scheduling capabilities</div>
                                </div>
                            </div>
                            
                            <a href="contact_sales.php?solution=telemedicine" class="solution-cta">Get Started</a>
                        </div>
                        
                        <div class="solution-image">
                            <img src="images/telemedicine.jpg" alt="HIPAA-compliant telemedicine platform" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Genomics Section -->
    <section id="genomics" class="solution-section">
        <div class="container">
            <div class="solution-card">
                <div class="solution-content">
                    <div class="solution-grid reverse">
                        <div class="solution-text">
                            <div class="solution-badge">Genomics</div>
                            <h2 class="solution-title">Advanced Genomics Research Platform</h2>
                            <p class="solution-description">Our genomics platform provides powerful tools for analyzing, visualizing, and managing complex genomic data, enabling precision medicine, targeted therapies, and groundbreaking research discoveries.</p>
                            
                            <div class="solution-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Advanced sequencing analysis with support for whole genome, exome, and RNA-seq data</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Interactive visualization tools for exploring genomic variations and patterns</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Secure, collaborative cloud-based environment for research teams</div>
                                </div>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>Machine learning models for predicting disease risk and treatment responses</div>
                                </div>
                            </div>
                            
                            <a href="contact_sales.php?solution=genomics" class="solution-cta">Explore Platform</a>
                        </div>
                        
                        <div class="solution-image">
                            <img src="images/genomics.jpg" alt="Genomics research platform" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="testimonials-heading">
                <h2>What Healthcare Leaders Say</h2>
                <p>Hear from medical professionals who have transformed their practice with FutureEdge Health solutions</p>
            </div>
            
            <div class="testimonials-container">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"FutureEdge Health's AI diagnostic system has revolutionized our radiology department. We're now detecting subtle abnormalities in scans that might have been missed before, and our diagnostic accuracy has improved significantly while reducing turnaround time."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="images/testimonial-1.jpg" alt="Dr. Jennifer Chen">
                        </div>
                        <div class="author-info">
                            <h4>Dr. Jennifer Chen</h4>
                            <p>Chief of Radiology, Memorial Healthcare</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"The remote monitoring platform has transformed how we care for our chronic disease patients. We've reduced readmissions by 32% and our patients feel more confident managing their conditions at home with the knowledge that we're monitoring their vitals."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="images/testimonial-2.jpg" alt="Dr. Michael Roberts">
                        </div>
                        <div class="author-info">
                            <h4>Dr. Michael Roberts</h4>
                            <p>Director of Telehealth, Coastal Medical Group</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"As a researcher focused on personalized cancer treatments, FutureEdge's genomics platform has accelerated our ability to analyze complex genomic data and identify potential therapeutic targets. The visualization tools are particularly impressive."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="images/testimonial-3.jpg" alt="Dr. Sarah Johnson">
                        </div>
                        <div class="author-info">
                            <h4>Dr. Sarah Johnson</h4>
                            <p>Genomics Researcher, University Medical Center</p>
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
                <h2>Ready to Transform Your Healthcare Delivery?</h2>
                <p>Discover how FutureEdge Health can help your organization improve patient outcomes, streamline clinical workflows, and deliver exceptional care through innovative technology solutions.</p>
                <div class="cta-buttons">
                    <a href="contact_sales.php" class="cta-btn cta-btn-primary">Schedule a Demo</a>
                    <a href="products.php" class="cta-btn cta-btn-secondary">Explore Products</a>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html> 