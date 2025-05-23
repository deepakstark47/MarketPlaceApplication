The visit tracking scripts (@activity.php and @visit_history.php) are not functioning properly when users access a product through the centralized marketplace (localhost:8013). However, they work correctly when the same product is accessed directly from the company's own site (localhost:8001).

✅ Works:
When a product is accessed directly from Company A’s website:
http://localhost:8001/products/product.php?id=4
→ Both @activity.php and @visit_history.php are triggered and log data correctly.

❌ Fails:
When the same product is accessed via the marketplace site:
http://localhost:8013/product_details.php?company_id=1&product_id=4
→ Neither @activity.php nor @visit_history.php are triggered, and no logs are recorded.

🧩 Key Insight:

localhost:8001 = Company A’s server

localhost:8013 = Marketplace server
The logging mechanism is only active on company websites but not on the marketplace server, even though the marketplace displays the same product.

🎯 Goal:
Ensure @activity.php and @visit_history.php are triggered and record visits correctly when a product is accessed from the marketplace (localhost:8013), just like it does from the company's site (localhost:8001).

you can always refer to tracking_helper.php and functions in company c which is working for the specific company c but i wanted to chagne for the whole marketplace use that helper file for the markplace based on the marketplace requirements reuse it in the tracking_helper and function php in the marketplace


and this is the marketplace requirements => Tracking of where the user has visited within the market place (in each of the member company).

fix it 

@visit_history.php is fixed now but iam getting the error for the @activity.php @MarketPlace fix it  which is An error occurred while retrieving activity statistics. you can refer to @activity.php  in other companies and this is the requirements @error.md and you can refer to company c files to implement and refer to @visit_history.php @tracking_helper.php @activity.php . you can refer to @site_config.php and @db_config.php and @functions.php @tracking_helper.php 
 previously it was working