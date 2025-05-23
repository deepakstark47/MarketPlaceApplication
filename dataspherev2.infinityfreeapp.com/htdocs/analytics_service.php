<?php
require_once 'db_config.php';

class AnalyticsService {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    /**
     * Get overall site statistics
     * 
     * @return array Statistics including total visits, unique visitors, etc.
     */
    public function getSiteStatistics() {
        try {
            $companyId = getCompanyId();
            
            // Get total product views
            $viewsStmt = $this->conn->prepare("
                SELECT COUNT(*) as total_visits
                FROM product_visits
                WHERE company_id = ?
            ");
            $viewsStmt->execute([$companyId]);
            $totalVisits = $viewsStmt->fetch(PDO::FETCH_ASSOC)['total_visits'];
            
            // Get unique visitors
            $uniqueStmt = $this->conn->prepare("
                SELECT COUNT(DISTINCT user_id) as unique_visitors
                FROM product_visits
                WHERE company_id = ?
            ");
            $uniqueStmt->execute([$companyId]);
            $uniqueVisitors = $uniqueStmt->fetch(PDO::FETCH_ASSOC)['unique_visitors'];
            
            // Get sales inquiries
            $inquiriesStmt = $this->conn->prepare("
                SELECT COUNT(*) as total_inquiries
                FROM company_b_sales_inquiries
            ");
            $inquiriesStmt->execute();
            $totalInquiries = $inquiriesStmt->fetch(PDO::FETCH_ASSOC)['total_inquiries'];
            
            // Get average rating
            $ratingStmt = $this->conn->prepare("
                SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews
                FROM reviews
                WHERE company_id = ?
            ");
            $ratingStmt->execute([$companyId]);
            $ratingData = $ratingStmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_visits' => $totalVisits,
                'unique_visitors' => $uniqueVisitors,
                'total_inquiries' => $totalInquiries,
                'average_rating' => round($ratingData['avg_rating'] ?? 0, 1),
                'total_reviews' => $ratingData['total_reviews'] ?? 0,
                'conversion_rate' => $totalVisits > 0 ? round(($totalInquiries / $totalVisits) * 100, 2) : 0
            ];
        } catch (PDOException $e) {
            error_log("Error in getSiteStatistics: " . $e->getMessage());
            return [
                'total_visits' => 0,
                'unique_visitors' => 0,
                'total_inquiries' => 0,
                'average_rating' => 0,
                'total_reviews' => 0,
                'conversion_rate' => 0
            ];
        }
    }
    
    /**
     * Get monthly visit trends for the specified time period
     * 
     * @param int $months Number of months to include
     * @return array Monthly data including labels and values
     */
    public function getMonthlyVisitTrends($months = 12) {
        try {
            $companyId = getCompanyId();
            
            $query = "
                SELECT 
                    DATE_FORMAT(visit_date, '%Y-%m') as month,
                    DATE_FORMAT(visit_date, '%b %Y') as month_label,
                    COUNT(*) as visit_count,
                    COUNT(DISTINCT user_id) as unique_visitors
                FROM product_visits
                WHERE company_id = ? AND visit_date >= DATE_SUB(CURRENT_DATE(), INTERVAL ? MONTH)
                GROUP BY DATE_FORMAT(visit_date, '%Y-%m'), DATE_FORMAT(visit_date, '%b %Y')
                ORDER BY month ASC
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$companyId, $months]);
            
            $labels = [];
            $visits = [];
            $visitors = [];
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $labels[] = $row['month_label'];
                $visits[] = intval($row['visit_count']);
                $visitors[] = intval($row['unique_visitors']);
            }
            
            // If we have fewer than $months data points, fill in the gaps
            if (count($labels) < $months) {
                $currentDate = new DateTime();
                $startDate = (new DateTime())->modify("-{$months} months");
                
                $allMonths = [];
                $allVisits = [];
                $allVisitors = [];
                
                // Create array of all expected months
                $period = new DatePeriod(
                    $startDate,
                    new DateInterval('P1M'),
                    $currentDate
                );
                
                foreach ($period as $date) {
                    $monthKey = $date->format('Y-m');
                    $monthLabel = $date->format('M Y');
                    $allMonths[$monthKey] = $monthLabel;
                    $allVisits[$monthKey] = 0;
                    $allVisitors[$monthKey] = 0;
                }
                
                // Fill in actual data
                for ($i = 0; $i < count($labels); $i++) {
                    $monthKey = date('Y-m', strtotime($labels[$i]));
                    $allVisits[$monthKey] = $visits[$i];
                    $allVisitors[$monthKey] = $visitors[$i];
                }
                
                // Convert back to indexed arrays
                $labels = array_values($allMonths);
                $visits = array_values($allVisits);
                $visitors = array_values($allVisitors);
            }
            
            return [
                'labels' => $labels,
                'visits' => $visits,
                'visitors' => $visitors
            ];
        } catch (PDOException $e) {
            error_log("Error in getMonthlyVisitTrends: " . $e->getMessage());
            // Return empty data
            return [
                'labels' => [],
                'visits' => [],
                'visitors' => []
            ];
        }
    }
    
    /**
     * Get top performing products based on various metrics
     * 
     * @param string $metric Metric to rank by (visits, inquiries, rating)
     * @param int $limit Number of products to return
     * @return array Top products with their stats
     */
    public function getTopPerformingProducts($metric = 'visits', $limit = 5) {
        try {
            $companyId = getCompanyId();
            
            $query = "";
            
            switch ($metric) {
                case 'visits':
                    $query = "
                        SELECT p.*, COUNT(v.visit_id) as metric_value
                        FROM company_b_products p
                        LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
                        GROUP BY p.product_id
                        ORDER BY metric_value DESC
                        LIMIT ?
                    ";
                    break;
                
                case 'inquiries':
                    $query = "
                        SELECT p.*, COUNT(si.inquiry_id) as metric_value
                        FROM company_b_products p
                        LEFT JOIN company_b_sales_inquiries si ON p.product_id = si.product_id
                        GROUP BY p.product_id
                        ORDER BY metric_value DESC
                        LIMIT ?
                    ";
                    break;
                
                case 'rating':
                    $query = "
                        SELECT p.*, AVG(r.rating) as metric_value, COUNT(r.review_id) as review_count
                        FROM company_b_products p
                        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
                        GROUP BY p.product_id
                        HAVING review_count > 0
                        ORDER BY metric_value DESC, review_count DESC
                        LIMIT ?
                    ";
                    break;
                
                default:
                    $query = "
                        SELECT p.*, COUNT(v.visit_id) as metric_value
                        FROM company_b_products p
                        LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
                        GROUP BY p.product_id
                        ORDER BY metric_value DESC
                        LIMIT ?
                    ";
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$companyId, $limit]);
            
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format metric value based on the type
            foreach ($result as &$row) {
                if ($metric === 'rating') {
                    $row['metric_value'] = round(floatval($row['metric_value']), 1);
                } else {
                    $row['metric_value'] = intval($row['metric_value']);
                }
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("Error in getTopPerformingProducts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get product category distribution
     * 
     * @return array Category distribution data
     */
    public function getProductCategoryDistribution() {
        try {
            $stmt = $this->conn->query("
                SELECT category, COUNT(*) as count 
                FROM company_b_products 
                GROUP BY category 
                ORDER BY count DESC
            ");
            
            $categories = [];
            $counts = [];
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $categories[] = $row['category'] ?: 'Uncategorized';
                $counts[] = intval($row['count']);
            }
            
            return [
                'categories' => $categories,
                'counts' => $counts
            ];
        } catch (PDOException $e) {
            error_log("Error in getProductCategoryDistribution: " . $e->getMessage());
            return [
                'categories' => [],
                'counts' => []
            ];
        }
    }
    
    /**
     * Get user demographics data
     * 
     * @return array User demographics including age groups, regions, etc.
     */
    public function getUserDemographics() {
        try {
            $companyId = getCompanyId();
            
            // In a real application, you would query user demographics from your database
            // For this example, we'll return placeholder data
            
            // Age distribution
            $ageGroups = ['18-24', '25-34', '35-44', '45-54', '55-64', '65+'];
            $ageDistribution = [15, 32, 28, 15, 7, 3]; // Percentages
            
            // Geographic data
            $regions = ['North America', 'Europe', 'Asia Pacific', 'Latin America', 'Africa', 'Middle East'];
            $regionDistribution = [45, 25, 15, 8, 4, 3]; // Percentages
            
            // Device usage
            $devices = ['Desktop', 'Mobile', 'Tablet'];
            $deviceDistribution = [58, 36, 6]; // Percentages
            
            return [
                'age' => [
                    'labels' => $ageGroups,
                    'data' => $ageDistribution
                ],
                'regions' => [
                    'labels' => $regions,
                    'data' => $regionDistribution
                ],
                'devices' => [
                    'labels' => $devices,
                    'data' => $deviceDistribution
                ]
            ];
        } catch (PDOException $e) {
            error_log("Error in getUserDemographics: " . $e->getMessage());
            return [
                'age' => ['labels' => [], 'data' => []],
                'regions' => ['labels' => [], 'data' => []],
                'devices' => ['labels' => [], 'data' => []]
            ];
        }
    }
    
    /**
     * Get conversion funnel analytics
     * 
     * @return array Conversion funnel data
     */
    public function getConversionFunnel() {
        try {
            $companyId = getCompanyId();
            
            // Get total visitors
            $visitorsStmt = $this->conn->prepare("
                SELECT COUNT(DISTINCT user_id) as total
                FROM product_visits
                WHERE company_id = ?
            ");
            $visitorsStmt->execute([$companyId]);
            $visitors = $visitorsStmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Get product view count
            $viewsStmt = $this->conn->prepare("
                SELECT COUNT(*) as total
                FROM product_visits
                WHERE company_id = ?
            ");
            $viewsStmt->execute([$companyId]);
            $views = $viewsStmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Get inquiry count
            $inquiriesStmt = $this->conn->prepare("
                SELECT COUNT(*) as total
                FROM company_b_sales_inquiries
            ");
            $inquiriesStmt->execute();
            $inquiries = $inquiriesStmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // In a real application, you would have data for conversions
            // For this example, we'll simulate it as a percentage of inquiries
            $conversions = round($inquiries * 0.35);
            
            return [
                'labels' => ['Visitors', 'Product Views', 'Inquiries', 'Conversions'],
                'data' => [$visitors, $views, $inquiries, $conversions]
            ];
        } catch (PDOException $e) {
            error_log("Error in getConversionFunnel: " . $e->getMessage());
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }
    
    /**
     * Get product performance analytics
     * 
     * @param int $productId Product ID to analyze
     * @return array Product analytics data
     */
    public function getProductAnalytics($productId) {
        try {
            $companyId = getCompanyId();
            
            // Get product views over time (monthly)
            $viewsQuery = "
                SELECT 
                    DATE_FORMAT(visit_date, '%Y-%m') as month,
                    DATE_FORMAT(visit_date, '%b %Y') as month_label,
                    COUNT(*) as visit_count
                FROM product_visits
                WHERE product_id = ? AND company_id = ? AND visit_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(visit_date, '%Y-%m'), DATE_FORMAT(visit_date, '%b %Y')
                ORDER BY month ASC
            ";
            
            $viewsStmt = $this->conn->prepare($viewsQuery);
            $viewsStmt->execute([$productId, $companyId]);
            
            $months = [];
            $views = [];
            
            while ($row = $viewsStmt->fetch(PDO::FETCH_ASSOC)) {
                $months[] = $row['month_label'];
                $views[] = intval($row['visit_count']);
            }
            
            // Get inquiries for this product
            $inquiriesQuery = "
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as month,
                    COUNT(*) as inquiry_count
                FROM company_b_sales_inquiries
                WHERE product_id = ? AND created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month ASC
            ";
            
            $inquiriesStmt = $this->conn->prepare($inquiriesQuery);
            $inquiriesStmt->execute([$productId]);
            
            $inquiryData = [];
            
            while ($row = $inquiriesStmt->fetch(PDO::FETCH_ASSOC)) {
                $inquiryData[$row['month']] = intval($row['inquiry_count']);
            }
            
            // Align inquiry data with view data
            $inquiries = [];
            
            foreach ($months as $index => $monthLabel) {
                $monthKey = date('Y-m', strtotime($monthLabel));
                $inquiries[$index] = isset($inquiryData[$monthKey]) ? $inquiryData[$monthKey] : 0;
            }
            
            // Calculate conversion rates
            $conversionRate = [];
            
            for ($i = 0; $i < count($views); $i++) {
                $conversionRate[$i] = $views[$i] > 0 ? round(($inquiries[$i] / $views[$i]) * 100, 1) : 0;
            }
            
            // Fill in any missing months to get a complete 12-month dataset
            if (count($months) < 12) {
                $currentDate = new DateTime();
                $startDate = (new DateTime())->modify("-12 months");
                
                $allMonths = [];
                $allViews = [];
                $allInquiries = [];
                $allConversionRates = [];
                
                // Create array of all expected months
                $period = new DatePeriod(
                    $startDate,
                    new DateInterval('P1M'),
                    $currentDate
                );
                
                foreach ($period as $date) {
                    $monthKey = $date->format('Y-m');
                    $monthLabel = $date->format('M Y');
                    $allMonths[$monthKey] = $monthLabel;
                    $allViews[$monthKey] = 0;
                    $allInquiries[$monthKey] = 0;
                    $allConversionRates[$monthKey] = 0;
                }
                
                // Fill in actual data
                for ($i = 0; $i < count($months); $i++) {
                    $monthKey = date('Y-m', strtotime($months[$i]));
                    if (isset($allMonths[$monthKey])) {
                        $allViews[$monthKey] = $views[$i];
                        $allInquiries[$monthKey] = $inquiries[$i];
                        $allConversionRates[$monthKey] = $conversionRate[$i];
                    }
                }
                
                // Convert back to indexed arrays
                $months = array_values($allMonths);
                $views = array_values($allViews);
                $inquiries = array_values($allInquiries);
                $conversionRate = array_values($allConversionRates);
            }
            
            // Get review information
            $reviewsStmt = $this->conn->prepare("
                SELECT COUNT(*) as total, AVG(rating) as average
                FROM reviews
                WHERE product_id = ? AND company_id = ?
            ");
            $reviewsStmt->execute([$productId, $companyId]);
            $reviewData = $reviewsStmt->fetch(PDO::FETCH_ASSOC);
            
            // Get related products based on common visitors
            $relatedStmt = $this->conn->prepare("
                SELECT 
                    p.product_id, 
                    p.name,
                    COUNT(DISTINCT v.user_id) as common_users
                FROM 
                    product_visits v1
                    JOIN product_visits v2 ON v1.user_id = v2.user_id AND v1.product_id != v2.product_id
                    JOIN company_b_products p ON v2.product_id = p.product_id
                WHERE 
                    v1.product_id = ? AND
                    v1.company_id = ? AND
                    v2.company_id = ?
                GROUP BY 
                    p.product_id, p.name
                ORDER BY 
                    common_users DESC
                LIMIT 5
            ");
            $relatedStmt->execute([$productId, $companyId, $companyId]);
            
            $relatedProducts = [];
            $maxCommonUsers = 0;
            
            while ($row = $relatedStmt->fetch(PDO::FETCH_ASSOC)) {
                $relatedProducts[] = [
                    'label' => $row['name'],
                    'value' => intval($row['common_users'])
                ];
                
                if (intval($row['common_users']) > $maxCommonUsers) {
                    $maxCommonUsers = intval($row['common_users']);
                }
            }
            
            // Convert common users count to percentage for visualization
            if ($maxCommonUsers > 0) {
                foreach ($relatedProducts as &$product) {
                    $product['percentage'] = round(($product['value'] / $maxCommonUsers) * 100);
                }
            }
            
            // Calculate key metrics
            $totalViews = array_sum($views);
            $totalInquiries = array_sum($inquiries);
            $avgMonthlyViews = round($totalViews / count(array_filter($views)));
            $avgConversionRate = $totalViews > 0 ? round(($totalInquiries / $totalViews) * 100, 1) : 0;
            
            // Find peak month
            $peakMonthIndex = array_search(max($views), $views);
            $peakMonth = $months[$peakMonthIndex];
            
            // Calculate growth rate (comparing first and last month)
            $firstMonthViews = $views[0];
            $lastMonthViews = end($views);
            $growthRate = $firstMonthViews > 0 ? round((($lastMonthViews - $firstMonthViews) / $firstMonthViews) * 100, 1) : 0;
            
            return [
                'monthly' => [
                    'labels' => $months,
                    'views' => $views,
                    'inquiries' => $inquiries,
                    'conversionRate' => $conversionRate
                ],
                'reviews' => [
                    'count' => intval($reviewData['total']),
                    'average' => round(floatval($reviewData['average']), 1)
                ],
                'relatedProducts' => $relatedProducts,
                'keyMetrics' => [
                    'totalViews' => $totalViews,
                    'avgViewsPerMonth' => $avgMonthlyViews,
                    'totalInquiries' => $totalInquiries,
                    'avgConversionRate' => $avgConversionRate,
                    'peakMonth' => $peakMonth,
                    'growthRate' => $growthRate
                ]
            ];
        } catch (PDOException $e) {
            error_log("Error in getProductAnalytics: " . $e->getMessage());
            return [
                'monthly' => [
                    'labels' => [],
                    'views' => [],
                    'inquiries' => [],
                    'conversionRate' => []
                ],
                'reviews' => [
                    'count' => 0,
                    'average' => 0
                ],
                'relatedProducts' => [],
                'keyMetrics' => [
                    'totalViews' => 0,
                    'avgViewsPerMonth' => 0,
                    'totalInquiries' => 0,
                    'avgConversionRate' => 0,
                    'peakMonth' => 'N/A',
                    'growthRate' => 0
                ]
            ];
        }
    }
}
?> 