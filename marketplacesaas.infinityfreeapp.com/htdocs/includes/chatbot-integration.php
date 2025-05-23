<?php
/**
 * Chatbot Integration File
 * Include this file at the end of pages where you want the chatbot to appear
 */

// Make sure Font Awesome is loaded
echo '<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">';

// Add any needed font dependencies for the chatbot
echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">';

// Add a script to ensure any existing chatbot elements are removed
echo '<script>
// Clean up any existing chatbot elements to prevent duplication
document.addEventListener("DOMContentLoaded", function() {
    // Force any existing chatbot elements to be removed first
    const existingChatbot = document.getElementById("marketplaceChatbot");
    if (existingChatbot) {
        existingChatbot.remove();
    }
    
    const existingToggle = document.querySelector(".chat-toggle");
    if (existingToggle) {
        existingToggle.remove();
    }
});
</script>';

// Add chatbot JavaScript with PHP interpolation to replace getSiteUrl
$jsContent = file_get_contents(__DIR__ . '/../js/chatbot.js');

// Replace the getSiteUrl JavaScript function with PHP version
$jsContent = str_replace(
    'function getSiteUrl(path) {
        return path; // This will be replaced by PHP when included
    }',
    'function getSiteUrl(path) {
        return "' . rtrim(getSiteUrl(''), '/') . '/" + path;
    }',
    $jsContent
);

// Output the JavaScript with a slight delay to ensure proper loading
echo '<script>' . $jsContent . '</script>';
?> 