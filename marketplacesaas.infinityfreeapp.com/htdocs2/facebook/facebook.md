I want to integrate a separate section for Facebook products in the website's navbar, creating a dedicated page for listing Facebook products for authenticated users. Below are the requirements:

Navbar Integration:
Add a distinct "Facebook Products" section in the navbar to navigate to a dedicated page for listing Facebook Marketplace products.
Facebook Products Page:
Create a separate page for authenticated users to list and view Facebook Marketplace products.
The page should accept the following inputs for each product:
Facebook Marketplace product URL: To fetch and display product details.
Image URL: To fetch and display the product image.
Product Title: To display the product name.
Product Description: To show the product details.
Display the fetched product details (image, title, description) on the page.
Theme and Design:
Design the Facebook Products page with a blueish Facebook-inspired theme (e.g., shades of blue, similar to Facebook's branding).
Use a non-white background to differentiate it from other pages.
Ensure this theme is isolated to the Facebook Products page and does not affect other website pages.
Database Integration:
Create a new table in the existing database (referenced in the mastersql folder) to store Facebook product listings.
Generate a separate SQL file for this table, including fields for:
Product URL
Image URL
Product Title
Product Description
User ID (to link to the authenticated user)
Ensure the table supports storing and retrieving product listings.
Authentication:
Only authenticated users (verified via the existing user table in the database) can list or view Facebook products.
Use the existing user authentication system from the database for login and user validation.
Isolation:
Ensure the Facebook Products page and its listings operate independently, with no impact on the design or functionality of other website pages.
Notes:

Use the existing database schema and authentication system.
Store the SQL file for the new table in the mastersql folder.
The Facebook Products page should be user-friendly and visually aligned with Facebook's aesthetic.