/**
 * Chatbot JavaScript
 * Implements a static popup chatbot with predefined options
 */

document.addEventListener('DOMContentLoaded', function() {
    // Create the chat toggle button (always visible)
    const chatToggle = document.createElement('div');
    chatToggle.className = 'chat-toggle';
    chatToggle.innerHTML = '<i class="fas fa-comments"></i>';
    chatToggle.style.position = 'fixed';
    chatToggle.style.bottom = '20px';
    chatToggle.style.right = '20px';
    chatToggle.style.width = '50px';
    chatToggle.style.height = '50px';
    chatToggle.style.backgroundColor = '#00FFFF';
    chatToggle.style.color = '#0B0E17';
    chatToggle.style.borderRadius = '50%';
    chatToggle.style.display = 'flex';
    chatToggle.style.alignItems = 'center';
    chatToggle.style.justifyContent = 'center';
    chatToggle.style.cursor = 'pointer';
    chatToggle.style.boxShadow = '0 0 10px rgba(0, 255, 255, 0.5)';
    chatToggle.style.zIndex = '9998';
    chatToggle.style.fontSize = '24px';
    chatToggle.style.transition = 'all 0.3s ease';
    
    // Check if chatbot was previously closed by the user
    if (localStorage.getItem('chatbotClosed') === 'true') {
        // Only show the toggle button if chatbot was closed
        document.body.appendChild(chatToggle);
        
        // Add event listener to reopen chatbot
        chatToggle.addEventListener('click', function() {
            // Remove from localStorage to show chatbot again
            localStorage.removeItem('chatbotClosed');
            // Hide the toggle button
            chatToggle.style.display = 'none';
            // Create and show the chatbot
            createChatbot();
        });
        
        return; // Don't show chatbot initially if user closed it
    }
    
    // Create and show chatbot immediately
    createChatbot();
    
    // Function to create and display the chatbot
    function createChatbot() {
        // Create chatbot elements
        const chatbotContainer = document.createElement('div');
        chatbotContainer.className = 'chatbot-container';
        chatbotContainer.id = 'marketplaceChatbot';
        
        // Create chatbot header
        const chatbotHeader = document.createElement('div');
        chatbotHeader.className = 'chatbot-header';
        chatbotHeader.innerHTML = `
            <div class="chatbot-title">
                <i class="fas fa-robot"></i> Marketplace Assistant
            </div>
            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Create chatbot body
        const chatbotBody = document.createElement('div');
        chatbotBody.className = 'chatbot-body';
        
        // Add welcome message immediately without typing animation
        const welcomeMessage = document.createElement('div');
        welcomeMessage.className = 'chatbot-message';
        welcomeMessage.innerHTML = 'Hi there! How can I assist you today?';
        welcomeMessage.style.animation = 'fadeIn 0.5s ease';
        chatbotBody.appendChild(welcomeMessage);
        
        // Create chatbot options - show immediately
        const chatbotOptions = document.createElement('div');
        chatbotOptions.className = 'chatbot-options';
        
        // Assemble the chatbot
        chatbotContainer.appendChild(chatbotHeader);
        chatbotContainer.appendChild(chatbotBody);
        chatbotContainer.appendChild(chatbotOptions);
        
        // Add the chatbot to the document
        document.body.appendChild(chatbotContainer);
        
        // Show chatbot immediately
        chatbotContainer.classList.add('show');
        
        // Add option buttons immediately
        chatbotOptions.innerHTML = `
            <button class="chatbot-option" id="viewCompanyProducts">
                <i class="fas fa-building"></i> View Company Products
            </button>
            <button class="chatbot-option" id="exploreFacebookProducts">
                <i class="fab fa-facebook"></i> Explore Facebook Vendor Products
            </button>
            <button class="chatbot-option" id="contactSupport">
                <i class="fas fa-headset"></i> Contact Support
            </button>
            
            <!-- Hidden sub-options for Company Products -->
            <div class="chatbot-suboptions" id="companyProductsSuboptions">
                <button class="chatbot-suboption" id="company1">
                    <i class="fas fa-building"></i> TechTrend Innovations
                </button>
                <button class="chatbot-suboption" id="company2">
                    <i class="fas fa-building"></i> DataSphere Solutions
                </button>
                <button class="chatbot-suboption" id="company3">
                    <i class="fas fa-building"></i> CloudPeak Systems
                </button>
            </div>
        `;
        
        // Add click event for View Company Products
        document.getElementById('viewCompanyProducts').addEventListener('click', function() {
            // Toggle suboptions
            const suboptions = document.getElementById('companyProductsSuboptions');
            suboptions.classList.toggle('show');
        });
        
        // Add click events for company buttons
        document.getElementById('company1').addEventListener('click', function() {
            window.location.href = getSiteUrl('company_products.php?company_id=1');
        });
        
        document.getElementById('company2').addEventListener('click', function() {
            window.location.href = getSiteUrl('company_products.php?company_id=2');
        });
        
        document.getElementById('company3').addEventListener('click', function() {
            window.location.href = getSiteUrl('company_products.php?company_id=3');
        });
        
        // Add click event for Explore Facebook Products
        document.getElementById('exploreFacebookProducts').addEventListener('click', function() {
            // Redirect to Facebook vendor products page
            window.location.href = getSiteUrl('facebook/facebook_public_listings.php');
        });
        
        // Add click event for Contact Support
        document.getElementById('contactSupport').addEventListener('click', function() {
            // Redirect to contact support page
            window.location.href = getSiteUrl('contact_support.php');
        });
        
        // Play sound immediately
        playChatSound();
        
        // Close chatbot and remember user's choice
        document.getElementById('chatbotClose').addEventListener('click', function() {
            // Store that user closed the chatbot
            localStorage.setItem('chatbotClosed', 'true');
            
            // Add the chat toggle button when closing
            document.body.appendChild(chatToggle);
            
            chatbotContainer.classList.remove('show');
            setTimeout(function() {
                chatbotContainer.remove();
            }, 500);
        });
    }
    
    // Optional: Play subtle click sound
    function playChatSound() {
        // Create a subtle click sound
        try {
            const audio = new Audio("data:audio/mp3;base64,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");
            audio.volume = 0.2;
            audio.play();
        } catch(e) {
            // Fail silently if audio can't be played
            console.log("Sound couldn't be played");
        }
    }
}); 