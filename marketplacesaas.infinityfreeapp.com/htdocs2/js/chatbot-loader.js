/**
 * Chatbot Loader Script
 * This is a backup script to ensure the chatbot loads correctly
 */

// Check if chatbot is already loaded
if (typeof window.chatbotLoaded === 'undefined') {
    window.chatbotLoaded = false;
    
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Check if chatbot container exists after a delay
        setTimeout(function() {
            // If no chatbot container is found, try to initialize it
            if (!document.getElementById('marketplaceChatbot') && !window.chatbotLoaded) {
                console.log('Chatbot not found, attempting to initialize...');
                window.chatbotLoaded = true;
                
                // Load chatbot CSS if not already loaded
                if (!document.querySelector('link[href*="chatbot.css"]')) {
                    const cssLink = document.createElement('link');
                    cssLink.rel = 'stylesheet';
                    cssLink.href = getSiteUrlFallback('css/chatbot.css');
                    document.head.appendChild(cssLink);
                }
                
                // Define getSiteUrl function if not already defined
                if (typeof window.getSiteUrl !== 'function') {
                    window.getSiteUrl = function(path) {
                        // Attempt to determine base URL
                        const baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '/');
                        return baseUrl + path;
                    };
                }
                
                // Load chatbot.js script
                const chatbotScript = document.createElement('script');
                chatbotScript.src = getSiteUrlFallback('js/chatbot.js');
                document.body.appendChild(chatbotScript);
            }
        }, 2000); // 2 second delay to let the main script load
    });
}

// Fallback function for getSiteUrl if it's not defined
function getSiteUrlFallback(path) {
    if (typeof window.getSiteUrl === 'function') {
        return window.getSiteUrl(path);
    } else {
        // Attempt to determine base URL
        const baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '/');
        return baseUrl + path;
    }
} 