<?php
// Product Data
$products = [
    1 => [
        'id' => 1,
        'name' => 'Enterprise Cloud Solutions',
        'short_desc' => 'Scalable cloud infrastructure for businesses of all sizes.',
        'image' => 'https://cdn.mos.cms.futurecdn.net/pL5rBKGq88cnoqgdJgCXGS.jpg',
        'description' => 'Our Enterprise Cloud Solutions provide a robust, scalable, and secure cloud infrastructure tailored to your business needs. Whether you\'re migrating existing systems or building new applications, our platform offers the flexibility and reliability you need to drive your business forward in the digital age.',
        'features' => [
            'Highly scalable infrastructure that grows with your business',
            'Multi-zone redundancy for 99.9% uptime guarantee',
            'Enterprise-grade security with data encryption at rest and in transit',
            'Pay-as-you-go pricing model for optimal cost efficiency',
            'Dedicated support team available 24/7',
            'Seamless integration with existing on-premise systems'
        ]
    ],
    2 => [
        'id' => 2,
        'name' => 'Custom Software Development',
        'short_desc' => 'Tailor-made software solutions to meet your unique business needs.',
        'image' => 'https://ncube.com/wp-content/uploads/2020/02/Top-8-Software-Development-Models.jpg',
        'description' => 'Our Custom Software Development services deliver bespoke solutions designed specifically for your business challenges. We follow an agile development methodology, working closely with your team to build software that perfectly aligns with your workflows, increases efficiency, and provides a competitive edge in your industry.',
        'features' => [
            'Comprehensive requirements analysis and solution design',
            'Agile development process with regular client feedback',
            'Cross-platform compatibility and responsive design',
            'Rigorous quality assurance and testing',
            'Detailed documentation and knowledge transfer',
            'Ongoing maintenance and support options'
        ]
    ],
    3 => [
        'id' => 3,
        'name' => 'Mobile App Development',
        'short_desc' => 'Native and cross-platform mobile applications for iOS and Android.',
        'image' => 'https://www.binaryfolks.com/media/blog/Reasons%20to%20build%20a%20mobile%20app/4428861.png',
        'description' => 'Our Mobile App Development team creates stunning, high-performance applications for iOS and Android platforms. Whether you need a native app for maximum performance or a cross-platform solution for broader reach, we deliver intuitive, feature-rich mobile experiences that engage users and drive your business objectives.',
        'features' => [
            'Native iOS and Android development',
            'Cross-platform solutions using React Native or Flutter',
            'Intuitive UI/UX design optimized for mobile interaction',
            'Offline functionality and data synchronization',
            'Integration with device features (camera, GPS, notifications)',
            'App Store and Google Play submission assistance'
        ]
    ],
    4 => [
        'id' => 4,
        'name' => 'Cybersecurity Services',
        'short_desc' => 'Comprehensive security solutions to protect your digital assets.',
        'image' => 'https://www.netaccess-india.com/wp-content/uploads/2024/04/managed-cyber-security.jpg',
        'description' => 'Our Cybersecurity Services provide robust protection for your critical digital assets against evolving threats. We take a proactive approach to security, combining advanced technology, expert knowledge, and industry best practices to defend your systems, protect sensitive data, and ensure business continuity.',
        'features' => [
            'Comprehensive security assessments and vulnerability scanning',
            'Penetration testing and security gap analysis',
            'Security architecture design and implementation',
            '24/7 security monitoring and incident response',
            'Security awareness training for employees',
            'Compliance assistance for GDPR, HIPAA, PCI-DSS, and more'
        ]
    ],
    5 => [
        'id' => 5,
        'name' => 'AI & Machine Learning Solutions',
        'short_desc' => 'Advanced AI technologies to drive business insights and automation.',
        'image' => 'https://www.mindinventory.com/blog/wp-content/uploads/2023/11/ai-ml-in-business-processes.webp',
        'description' => 'Our AI & Machine Learning Solutions harness the power of artificial intelligence to transform your business processes, derive actionable insights from your data, and create intelligent automation systems. We develop custom AI solutions tailored to your specific industry challenges, helping you stay ahead of the competition.',
        'features' => [
            'Predictive analytics and forecasting models',
            'Natural language processing for text analysis',
            'Computer vision for image and video analysis',
            'Recommendation systems and personalization engines',
            'Business process automation through AI',
            'Custom machine learning models trained on your data'
        ]
    ],
    6 => [
        'id' => 6,
        'name' => 'Data Analytics & Business Intelligence',
        'short_desc' => 'Transform your data into actionable insights with our analytics solutions.',
        'image' => 'https://gdcitsolutions.com/wp-content/uploads/Business-Intelligence-Data-Analytics.jpg',
        'description' => 'Our Data Analytics & Business Intelligence services help you unlock the value hidden in your data. We implement comprehensive analytics solutions that collect, process, and visualize data from across your organization, providing real-time insights that drive informed decision-making and strategic planning.',
        'features' => [
            'Data warehouse design and implementation',
            'ETL processes for data integration across systems',
            'Custom dashboard development for real-time monitoring',
            'Advanced analytics with statistical modeling',
            'Self-service BI tools for business users',
            'Big data processing for handling large-scale datasets'
        ]
    ],
    7 => [
        'id' => 7,
        'name' => 'Blockchain Development',
        'short_desc' => 'Secure and transparent blockchain solutions for modern businesses.',
        'image' => 'https://www.xceltec.com/wp-content/uploads/2019/11/why-choose-block-chain.jpg',
        'description' => 'Our Blockchain Development services offer cutting-edge solutions for businesses looking to leverage distributed ledger technology. We develop custom blockchain applications that provide enhanced security, transparency, and efficiency for various use cases including supply chain management, secure record-keeping, and digital asset transactions.',
        'features' => [
            'Custom blockchain application development',
            'Smart contract development and audit',
            'Integration with existing enterprise systems',
            'Private and consortium blockchain implementations',
            'Tokenization and digital asset management',
            'Blockchain security and compliance consulting'
        ]
    ],
    8 => [
        'id' => 8,
        'name' => 'IoT Solutions',
        'short_desc' => 'Connect and manage your devices with our IoT infrastructure.',
        'image' => 'https://dlytica-website-ebcabmbghrh5h7h6.canadacentral-01.azurewebsites.net/wp-content/uploads/2023/06/IOT.jpg',
        'description' => 'Our IoT Solutions enable you to connect, monitor, and manage devices across your organization. We design and implement comprehensive Internet of Things ecosystems that collect and analyze data from sensors and connected devices, creating smart environments and enabling data-driven operational improvements.',
        'features' => [
            'End-to-end IoT system architecture design',
            'Sensor selection and integration',
            'Secure device connectivity and management',
            'Real-time data processing and analytics',
            'Edge computing for reduced latency',
            'Custom dashboards for device monitoring and control'
        ]
    ],
    9 => [
        'id' => 9,
        'name' => 'DevOps Consulting',
        'short_desc' => 'Streamline your development and operations with expert guidance.',
        'image' => 'https://devopedia.org/images/article/54/7602.1513404277.png',
        'description' => 'Our DevOps Consulting services help organizations streamline software development and IT operations, enabling faster delivery of high-quality applications. We implement DevOps practices, tools, and automation to improve collaboration, increase deployment frequency, and reduce time-to-market for your software products.',
        'features' => [
            'DevOps assessment and roadmap creation',
            'CI/CD pipeline implementation',
            'Infrastructure as Code (IaC) adoption',
            'Containerization with Docker and Kubernetes',
            'Automated testing and quality assurance',
            'Monitoring and observability solution implementation'
        ]
    ],
    10 => [
        'id' => 10,
        'name' => 'IT Infrastructure Management',
        'short_desc' => 'Comprehensive management and support for your IT infrastructure.',
        'image' => 'https://computerplusng.com/wp-content/uploads/2020/01/it-infrastructure.jpg',
        'description' => 'Our IT Infrastructure Management services provide end-to-end support for your technology stack, ensuring optimal performance, reliability, and security. We handle the complexity of managing servers, networks, and systems, allowing your team to focus on core business objectives without worrying about technical issues.',
        'features' => [
            '24/7 monitoring and proactive issue resolution',
            'Server and network management',
            'Cloud infrastructure optimization',
            'Backup and disaster recovery solutions',
            'IT asset management and lifecycle planning',
            'Regular security updates and patch management'
        ]
    ]
];


/**
 * Track recently visited product IDs in a cookie.
 */
function updateRecentlyVisited($productId) {
    if (!isset($_COOKIE['recently_visited'])) {
        $recentlyVisited = [];
    } else {
        $recentlyVisited = json_decode($_COOKIE['recently_visited'], true);
    }

    // Remove existing entry for this product if found
    if (($key = array_search($productId, $recentlyVisited)) !== false) {
        unset($recentlyVisited[$key]);
    }

    // Add new product ID to the front
    array_unshift($recentlyVisited, $productId);

    // Keep only last 5
    $recentlyVisited = array_slice($recentlyVisited, 0, 5);

    // Save back to cookie
    setcookie('recently_visited', json_encode($recentlyVisited), time() + (86400 * 30), "/");
}

/**
 * Track how many times each product is visited in a cookie.
 */
function updateMostVisited($productId) {
    if (!isset($_COOKIE['visit_count'])) {
        $visitCount = [];
    } else {
        $visitCount = json_decode($_COOKIE['visit_count'], true);
    }

    // Increment the visit count
    if (!isset($visitCount[$productId])) {
        $visitCount[$productId] = 1;
    } else {
        $visitCount[$productId]++;
    }

    // Save back to cookie
    setcookie('visit_count', json_encode($visitCount), time() + (86400 * 30), "/");
}

/**
 * Helper function to return the correct image URL. 
 * If `$imageFilename` starts with "http://" or "https://", we assume it's already a full remote URL.
 * Otherwise, use a local path or placeholder.
 */
function getProductImageUrl($imageFilename) {
    // If image is null or empty, return a placeholder
    if (empty($imageFilename)) {
        return 'https://via.placeholder.com/300x200/3498db/ffffff?text=No+Image';
    }
    
    // If it's a full URL, just return it
    if (preg_match('/^https?:\/\//', $imageFilename)) {
        return $imageFilename;
    }

    // For local image files, construct the path relative to the document root
    $imagePath = 'images/products/' . $imageFilename;
    
    // Check if the file actually exists locally (only needed if you have local images)
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $imagePath;
    if (file_exists($fullPath)) {
        return $imagePath;
    }
    
    // If the local file doesn't exist, use a placeholder
    return 'https://via.placeholder.com/300x200/3498db/ffffff?text=' . urlencode(str_replace('.jpg', '', $imageFilename));
}
?>