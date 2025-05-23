<?php
require_once 'db_config.php';

class ProductService {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getAllProducts() {
        try {
            $stmt = $this->conn->query("SELECT * FROM company_c_products ORDER BY name");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getProductById($productId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM company_c_products WHERE product_id = ?");
            $stmt->execute([$productId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function trackProductVisit($productId, $userId = null) {
        try {
            // Get company ID using the getCompanyId function
            $companyId = getCompanyId();
            
            // Insert visit record
            $stmt = $this->conn->prepare("
                INSERT INTO product_visits (user_id, product_id, company_id) 
                VALUES (?, ?, ?)
            ");
            return $stmt->execute([$userId, $productId, $companyId]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function getMostVisitedProducts($limit = 5) {
        try {
            $companyId = getCompanyId();
            $limit = (int)$limit;
            $sql = "
                SELECT p.*, COUNT(v.product_id) as visit_count
                FROM company_c_products p
                LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
                GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at
                ORDER BY visit_count DESC
                LIMIT $limit
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$companyId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getMostVisitedProducts: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRecentlyVisitedProducts($userId, $limit = 5) {
        try {
            $companyId = getCompanyId();
            
            $stmt = $this->conn->prepare("
                SELECT DISTINCT p.*
                FROM company_c_products p
                JOIN product_visits v ON p.product_id = v.product_id
                WHERE v.user_id = ? AND v.company_id = ?
                ORDER BY v.visit_date DESC
                LIMIT ?
            ");
            $stmt->execute([$userId, $companyId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function addReview($productId, $userId, $rating, $reviewText) {
        try {
            // Get company ID using the getCompanyId function
            $companyId = getCompanyId();
            
            // Insert review
            $stmt = $this->conn->prepare("
                INSERT INTO reviews (user_id, product_id, company_id, rating, review_text) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$userId, $productId, $companyId, $rating, $reviewText]);
            
            return ['success' => true, 'message' => 'Review added successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add review: ' . $e->getMessage()];
        }
    }
    
    public function getProductReviews($productId) {
        try {
            $companyId = getCompanyId();
            
            $stmt = $this->conn->prepare("
                SELECT r.*, u.username 
                FROM reviews r
                JOIN users u ON r.user_id = u.user_id
                WHERE r.product_id = ? AND r.company_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([$productId, $companyId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getProductAverageRating($productId) {
        try {
            $companyId = getCompanyId();
            
            $stmt = $this->conn->prepare("
                SELECT AVG(rating) as average_rating, COUNT(*) as review_count
                FROM reviews
                WHERE product_id = ? AND company_id = ?
            ");
            $stmt->execute([$productId, $companyId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['average_rating' => 0, 'review_count' => 0];
        }
    }
    
    public function getTopRatedProducts($limit = 5) {
        try {
            $companyId = getCompanyId();
            $limit = (int)$limit;
            $sql = "
                SELECT p.*, AVG(r.rating) as average_rating, COUNT(r.review_id) as review_count
                FROM company_c_products p
                JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
                GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at
                HAVING COUNT(r.review_id) > 0
                ORDER BY average_rating DESC, review_count DESC
                LIMIT $limit
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$companyId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getTopRatedProducts: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRecentlyAddedProducts($limit = 5) {
        try {
            $limit = (int)$limit;
            $sql = "
                SELECT * FROM company_c_products
                ORDER BY created_at DESC
                LIMIT $limit
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getFastestGrowingProducts($limit = 5) {
        try {
            $companyId = getCompanyId();
            $limit = (int)$limit;
            $sql = "
                SELECT p.*, 
                       COUNT(v.product_id) as total_visits,
                       COUNT(CASE WHEN v.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as recent_visits,
                       (COUNT(CASE WHEN v.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) / 
                        GREATEST(COUNT(CASE WHEN v.visit_date < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END), 1)) * 100 as growth_percentage
                FROM company_c_products p
                LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
                GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at
                HAVING recent_visits > 0
                ORDER BY recent_visits DESC, growth_percentage DESC
                LIMIT $limit
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$companyId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getFastestGrowingProducts: " . $e->getMessage());
            return [];
        }
    }
    
    public function getMostRecommendedProducts($limit = 5) {
        try {
            $companyId = getCompanyId();
            $limit = (int)$limit;
            $sql = "
                WITH product_metrics AS (
                    SELECT 
                        p.*,
                        COUNT(DISTINCT r.review_id) as review_count,
                        AVG(r.rating) as average_rating,
                        COUNT(DISTINCT v.visit_id) as total_visits,
                        COUNT(DISTINCT CASE WHEN v.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN v.visit_id END) as recent_visits,
                        (COALESCE(AVG(r.rating), 0) * 15) + 
                        (COUNT(DISTINCT r.review_id) * 5) + 
                        (COUNT(DISTINCT v.visit_id) * 0.5) as recommendation_score
                    FROM company_c_products p
                    LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
                    LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
                    GROUP BY p.product_id
                )
                SELECT * FROM product_metrics
                WHERE review_count > 0 OR total_visits > 0
                ORDER BY recommendation_score DESC
                LIMIT ?
            ";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$companyId, $companyId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getMostRecommendedProducts: " . $e->getMessage());
            return [];
        }
    }
    
    public function searchProducts($searchTerm, $category = null) {
        try {
            $query = "
                SELECT * FROM company_c_products
                WHERE (name LIKE ? OR description LIKE ?)
            ";
            
            $params = ["%$searchTerm%", "%$searchTerm%"];
            
            if ($category) {
                $query .= " AND category = ?";
                $params[] = $category;
            }
            
            $query .= " ORDER BY name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getProductCategories() {
        try {
            $stmt = $this->conn->query("
                SELECT DISTINCT category FROM company_c_products
                WHERE category IS NOT NULL
                ORDER BY category
            ");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getProductsByCategory($category) {
        try {
            $stmt = $this->conn->prepare("
                SELECT * FROM company_c_products
                WHERE category = ?
                ORDER BY name
            ");
            $stmt->execute([$category]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function saveSalesInquiry($productId, $name, $email, $phone, $company, $message) {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO company_c_sales_inquiries (product_id, name, email, phone, company_name, message) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$productId, $name, $email, $phone, $company, $message]);
            return ['success' => true, 'message' => 'Inquiry successfully saved'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to save inquiry: ' . $e->getMessage()];
        }
    }
    
    public function getSalesInquiries($limit = null) {
        try {
            $query = "
                SELECT si.*, p.name as product_name
                FROM company_c_sales_inquiries si
                LEFT JOIN company_c_products p ON si.product_id = p.product_id
                ORDER BY si.created_at DESC
            ";
            
            if ($limit !== null) {
                $query .= " LIMIT " . (int)$limit;
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getSalesInquiryById($inquiryId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT si.*, p.name as product_name
                FROM company_c_sales_inquiries si
                LEFT JOIN company_c_products p ON si.product_id = p.product_id
                WHERE si.inquiry_id = ?
            ");
            $stmt->execute([$inquiryId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function updateSalesInquiryStatus($inquiryId, $status) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE company_c_sales_inquiries
                SET status = ?
                WHERE inquiry_id = ?
            ");
            return $stmt->execute([$status, $inquiryId]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?> 