<?php
/**
 * Chatbot Integration File
 * Include this file at the end of pages where you want the chatbot to appear
 */

// Add chatbot CSS
echo '<link href="' . getSiteUrl('css/chatbot.css') . '" rel="stylesheet">';

// Add chatbot JavaScript directly via script tag instead of trying to modify it
echo '<script>
// Directly define the getSiteUrl function that will be used in chatbot.js
function getSiteUrl(path) {
    return "' . rtrim(getSiteUrl(''), '/') . '/" + path;
}
</script>';

// Add the chatbot.js file directly
echo '<script src="' . getSiteUrl('js/chatbot.js') . '"></script>';
?> 