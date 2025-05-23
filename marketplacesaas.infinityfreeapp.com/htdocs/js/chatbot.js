/**
 * Chatbot JavaScript - Cyberpunk Theme
 * Implements a static popup chatbot with predefined options
 */

document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit to ensure all DOM elements are fully loaded
    setTimeout(function() {
        // Remove any existing chatbot elements first
        const existingChatbot = document.getElementById('marketplaceChatbot');
        if (existingChatbot) {
            existingChatbot.remove();
        }
        
        const existingToggle = document.querySelector('.chat-toggle');
        if (existingToggle) {
            existingToggle.remove();
        }
        
        initChatbot();
    }, 300);
    
    function initChatbot() {
        // Create the chat toggle button
        const chatToggle = document.createElement('div');
        chatToggle.className = 'chat-toggle';
        chatToggle.innerHTML = '<i class="fas fa-comments"></i>';
        
        // Apply direct styles to ensure it displays correctly
        Object.assign(chatToggle.style, {
            position: 'fixed',
            bottom: '30px',
            right: '30px',
            width: '60px',
            height: '60px',
            backgroundColor: '#00FFFF',
            color: '#0B0E17',
            borderRadius: '50%',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            cursor: 'pointer',
            boxShadow: '0 0 20px rgba(0, 255, 255, 0.7), 0 0 40px rgba(0, 255, 255, 0.3)',
            zIndex: '10000',
            fontSize: '28px',
            transition: 'all 0.3s ease',
            border: 'none'
        });
        
        // Check if chatbot was previously closed by the user
        if (localStorage.getItem('chatbotClosed') === 'true') {
            // Only show the toggle button if chatbot was closed
            document.body.appendChild(chatToggle);
            
            // Add event listener to reopen chatbot
            chatToggle.addEventListener('click', function() {
                localStorage.removeItem('chatbotClosed');
                chatToggle.remove();
                createChatbot();
            });
            
            return; // Don't show chatbot initially if user closed it
        }
        
        // Create and show chatbot immediately
        createChatbot();
        
        // Function to create and display the chatbot
        function createChatbot() {
            // Create chatbot container
            const chatbotContainer = document.createElement('div');
            chatbotContainer.id = 'marketplaceChatbot';
            chatbotContainer.className = 'chatbot-container';
            
            // Apply direct styles to ensure it displays correctly
            Object.assign(chatbotContainer.style, {
                position: 'fixed',
                bottom: '30px',
                right: '30px',
                width: '350px',
                maxHeight: '500px',
                backgroundColor: '#0B0E17',
                borderRadius: '15px',
                border: '1px solid rgba(0, 255, 255, 0.3)',
                boxShadow: '0 0 20px rgba(0, 255, 255, 0.4), 0 0 40px rgba(0, 255, 255, 0.2)',
                display: 'flex',
                flexDirection: 'column',
                overflow: 'hidden',
                zIndex: '10000',
                opacity: '0',
                transform: 'translateY(20px)',
                transition: 'opacity 0.5s ease, transform 0.5s ease',
                fontFamily: "'Poppins', 'Segoe UI', sans-serif",
                color: '#FFFFFF'
            });
            
            // Create chatbot header
            const chatbotHeader = document.createElement('div');
            chatbotHeader.className = 'chatbot-header';
            
            Object.assign(chatbotHeader.style, {
                padding: '15px',
                background: '#151A26',
                display: 'flex',
                justifyContent: 'space-between',
                alignItems: 'center',
                borderBottom: '1px solid rgba(0, 255, 255, 0.3)'
            });
            
            chatbotHeader.innerHTML = `
                <div style="color: #FFFFFF; font-weight: 600; font-size: 1.1rem; display: flex; align-items: center;">
                    <i class="fas fa-robot" style="margin-right: 8px; color: #00FFFF;"></i> Marketplace Assistant
                </div>
                <button id="chatbotClose" style="width: 30px; height: 30px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; border: none; color: #FFFFFF;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            // Create chatbot body
            const chatbotBody = document.createElement('div');
            chatbotBody.className = 'chatbot-body';
            
            Object.assign(chatbotBody.style, {
                padding: '20px',
                flexGrow: '1',
                overflowY: 'auto',
                maxHeight: '300px'
            });
            
            // Add welcome message
            const welcomeMessage = document.createElement('div');
            welcomeMessage.className = 'chatbot-message';
            welcomeMessage.innerHTML = 'Hi there! How can I assist you today?';
            
            Object.assign(welcomeMessage.style, {
                background: 'rgba(255, 255, 255, 0.05)',
                padding: '15px',
                borderRadius: '10px',
                color: '#FFFFFF',
                borderLeft: '3px solid #00FFFF',
                marginBottom: '15px',
                position: 'relative',
                overflow: 'hidden',
                animation: 'fadeIn 0.5s ease'
            });
            
            chatbotBody.appendChild(welcomeMessage);
            
            // Create chatbot options
            const chatbotOptions = document.createElement('div');
            chatbotOptions.className = 'chatbot-options';
            
            Object.assign(chatbotOptions.style, {
                padding: '0 20px 20px',
                display: 'flex',
                flexDirection: 'column'
            });
            
            // Create the options HTML
            chatbotOptions.innerHTML = `
                <button id="viewCompanyProducts" style="display: block; width: 100%; background: transparent; border: 1px solid #00FFFF; color: #00FFFF; padding: 12px; margin-bottom: 10px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; position: relative; overflow: hidden; text-decoration: none; font-size: 14px;">
                    <i class="fas fa-building" style="margin-right: 8px;"></i> View Company Products
                </button>
                
                <div id="companyProductsSuboptions" style="display: none; padding-top: 10px; margin-top: -5px; margin-bottom: 10px;">
                    <button id="company1" style="display: block; width: 100%; background: transparent; border: 1px solid #FF00FF; color: #FF00FF; padding: 10px; margin-bottom: 8px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; font-size: 0.9em; margin-left: 10px; position: relative; overflow: hidden; text-decoration: none;">
                        <i class="fas fa-building" style="margin-right: 8px;"></i> TechTrend Innovations
                    </button>
                    <button id="company2" style="display: block; width: 100%; background: transparent; border: 1px solid #FF00FF; color: #FF00FF; padding: 10px; margin-bottom: 8px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; font-size: 0.9em; margin-left: 10px; position: relative; overflow: hidden; text-decoration: none;">
                        <i class="fas fa-building" style="margin-right: 8px;"></i> DataSphere Solutions
                    </button>
                    <button id="company3" style="display: block; width: 100%; background: transparent; border: 1px solid #FF00FF; color: #FF00FF; padding: 10px; margin-bottom: 8px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; font-size: 0.9em; margin-left: 10px; position: relative; overflow: hidden; text-decoration: none;">
                        <i class="fas fa-building" style="margin-right: 8px;"></i> CloudPeak Systems
                    </button>
                </div>
                
                <button id="exploreFacebookProducts" style="display: block; width: 100%; background: transparent; border: 1px solid #00FFFF; color: #00FFFF; padding: 12px; margin-bottom: 10px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; position: relative; overflow: hidden; text-decoration: none; font-size: 14px;">
                    <i class="fab fa-facebook" style="margin-right: 8px;"></i> Explore Facebook Vendor Products
                </button>
                
                <button id="contactSupport" style="display: block; width: 100%; background: transparent; border: 1px solid #00FFFF; color: #00FFFF; padding: 12px; margin-bottom: 10px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; text-align: left; position: relative; overflow: hidden; text-decoration: none; font-size: 14px;">
                    <i class="fas fa-headset" style="margin-right: 8px;"></i> Contact Support
                </button>
            `;
            
            // Assemble the chatbot
            chatbotContainer.appendChild(chatbotHeader);
            chatbotContainer.appendChild(chatbotBody);
            chatbotContainer.appendChild(chatbotOptions);
            
            // Add the chatbot to the document body
            document.body.appendChild(chatbotContainer);
            
            // Show chatbot with animation
            setTimeout(function() {
                chatbotContainer.style.opacity = '1';
                chatbotContainer.style.transform = 'translateY(0)';
            }, 100);
            
            // Add hover effects to buttons
            const allButtons = chatbotContainer.querySelectorAll('button');
            allButtons.forEach(function(button) {
                if (button.id !== 'chatbotClose') {
                    button.addEventListener('mouseover', function() {
                        if (button.id.startsWith('company')) {
                            button.style.background = '#FF00FF';
                            button.style.color = '#0B0E17';
                            button.style.transform = 'translateY(-2px)';
                            button.style.boxShadow = '0 5px 15px rgba(255, 0, 255, 0.4)';
                        } else {
                            button.style.background = '#00FFFF';
                            button.style.color = '#0B0E17';
                            button.style.transform = 'translateY(-2px)';
                            button.style.boxShadow = '0 5px 15px rgba(0, 255, 255, 0.4)';
                        }
                    });
                    
                    button.addEventListener('mouseout', function() {
                        button.style.background = 'transparent';
                        button.style.color = button.id.startsWith('company') ? '#FF00FF' : '#00FFFF';
                        button.style.transform = 'translateY(0)';
                        button.style.boxShadow = 'none';
                    });
                }
            });
            
            // Add click event for View Company Products
            document.getElementById('viewCompanyProducts').addEventListener('click', function() {
                const suboptions = document.getElementById('companyProductsSuboptions');
                suboptions.style.display = suboptions.style.display === 'none' ? 'block' : 'none';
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
                window.location.href = getSiteUrl('facebook/facebook_public_listings.php');
            });
            
            // Add click event for Contact Support
            document.getElementById('contactSupport').addEventListener('click', function() {
                window.location.href = getSiteUrl('contact_support.php');
            });
            
            // Play sound
            playChatSound();
            
            // Close chatbot and remember user's choice
            document.getElementById('chatbotClose').addEventListener('click', function() {
                localStorage.setItem('chatbotClosed', 'true');
                
                chatbotContainer.style.opacity = '0';
                chatbotContainer.style.transform = 'translateY(20px)';
                
                setTimeout(function() {
                    chatbotContainer.remove();
                    document.body.appendChild(chatToggle);
                }, 500);
            });
        }
    }
    
    // Helper function to get site URL (will be replaced by PHP)
    function getSiteUrl(path) {
        return path; // This will be replaced by PHP when included
    }
    
    // Play subtle click sound
    function playChatSound() {
        try {
            const audio = new Audio("data:audio/mp3;base64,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");
            audio.volume = 0.2;
            audio.play();
        } catch(e) {
            console.log("Sound couldn't be played");
        }
    }
    
    // Add keyframe animations
    const styleSheet = document.createElement('style');
    styleSheet.type = 'text/css';
    styleSheet.innerHTML = `
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(styleSheet);
}); 