<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';
require_once 'includes/helpers.php';

// Process form submission
$formSubmitted = false;
$formError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple form processing - in a real app, you would send emails, save to database, etc.
    if (
        !empty($_POST['name']) && 
        !empty($_POST['email']) && 
        !empty($_POST['subject']) && 
        !empty($_POST['message'])
    ) {
        $formSubmitted = true;
        
        // In a real application, you would process the form data here
        // For example: send an email, save to database, etc.
        
        // For now, we'll just simulate a successful submission
    } else {
        $formError = true;
    }
}

// Page title
$pageTitle = "Contact Support - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <style>
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bs-primary);
            font-size: 1.5rem;
        }
        
        .contact-info-item {
            transition: all 0.3s ease;
        }
        
        .contact-info-item:hover {
            transform: translateY(-5px);
        }
        
        .contact-form {
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .success-message {
            padding: 30px;
            text-align: center;
            background-color: rgba(25, 135, 84, 0.1);
            border-radius: 15px;
            border-left: 5px solid var(--bs-success);
        }
        
        .support-image {
            max-width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center mb-5" data-aos="fade-up">
                <h1 class="mb-3">Contact Support</h1>
                <p class="lead">Our team is here to help you with any questions or concerns.</p>
            </div>
        </div>
        
        <?php if ($formSubmitted): ?>
            <!-- Success message after form submission -->
            <div class="row mb-5" data-aos="fade-up">
                <div class="col-lg-8 offset-lg-2">
                    <div class="success-message">
                        <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                        <h3>Thank You for Contacting Us!</h3>
                        <p class="mb-0">Your message has been received. Our support team will respond to your inquiry within 24 hours.</p>
                        <div class="mt-4">
                            <a href="<?php echo getSiteUrl('index.php'); ?>" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i> Return to Homepage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Contact Information -->
                <div class="col-md-5 mb-4" data-aos="fade-up">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="card-title mb-4">Get In Touch</h2>
                            
                            <div class="contact-info-item d-flex align-items-center mb-4">
                                <div class="icon-circle me-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Phone Support</h5>
                                    <p class="mb-0">+1 (800) 555-2938</p>
                                    <small class="text-muted">Mon-Fri: 9:00 AM - 6:00 PM</small>
                                </div>
                            </div>
                            
                            <div class="contact-info-item d-flex align-items-center mb-4">
                                <div class="icon-circle me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Email Support</h5>
                                    <p class="mb-0">support@marketlux.io</p>
                                    <small class="text-muted">We respond within 24 hours</small>
                                </div>
                            </div>
                            
                            <div class="contact-info-item d-flex align-items-center mb-4">
                                <div class="icon-circle me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Headquarters</h5>
                                    <p class="mb-0">123 Market Street<br>Suite 456<br>San Francisco, CA 94105</p>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <h5>Follow Us</h5>
                                <div class="d-flex">
                                    <a href="#" class="me-3 text-primary fs-4"><i class="fab fa-facebook"></i></a>
                                    <a href="#" class="me-3 text-info fs-4"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="me-3 text-danger fs-4"><i class="fab fa-instagram"></i></a>
                                    <a href="#" class="text-primary fs-4"><i class="fab fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="col-md-7 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card contact-form h-100">
                        <div class="card-body p-4">
                            <h2 class="card-title mb-4">Send Us a Message</h2>
                            
                            <?php if ($formError): ?>
                                <div class="alert alert-danger" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i> Please fill out all required fields.
                                </div>
                            <?php endif; ?>
                            
                            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="consent" name="consent" required>
                                    <label class="form-check-label" for="consent">
                                        I agree to the <a href="#">Privacy Policy</a> and consent to being contacted about my inquiry.
                                    </label>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Section -->
            <div class="row mt-4 mb-5" data-aos="fade-up">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-center mb-4">Frequently Asked Questions</h2>
                            
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                            How do I create an account?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            To create an account, click on the "Sign Up" button in the navigation bar. Fill out the registration form with your details and submit. You'll receive a confirmation email to verify your account.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                            How can I view products from a specific company?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You can view products from specific companies by selecting "All Products" from the navigation menu and then using the filter option to select a specific company. Alternatively, you can click on the company name when browsing products.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                            What is the Facebook Marketplace integration?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Our Facebook Marketplace integration allows you to browse products from Facebook vendors directly on our platform. You can access this feature through the "Facebook Marketplace" link in the navigation menu or through the third-party vendor section on the homepage.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                            How can I get help from the chatbot?
                                        </button>
                                    </h2>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Our chatbot appears automatically when you visit our website. You can use it to navigate to different sections of the site, view products from specific companies, or access contact information. If you've closed the chatbot, you can reopen it by clicking the chat icon in the bottom-right corner.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html> 