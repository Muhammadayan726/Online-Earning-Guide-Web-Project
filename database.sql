-- ============================================
-- Online Earning Guide Platform - Database Setup
-- Import this file in phpMyAdmin to get started
-- ============================================

CREATE DATABASE IF NOT EXISTS online_earning_guide;
USE online_earning_guide;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Guides table
CREATE TABLE IF NOT EXISTS guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    steps TEXT NOT NULL,
    top_platforms TEXT,
    tips TEXT,
    category_id INT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Comments table
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    guide_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (guide_id) REFERENCES guides(id) ON DELETE CASCADE
);

-- Admin table (separate from users)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ============================================
-- Sample Data
-- ============================================

-- Default admin (username: admin, password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Categories
INSERT INTO categories (name, description) VALUES 
('Freelancing', 'Learn how to earn money by offering your skills as a freelancer on top platforms worldwide.'),
('Crypto', 'Explore how to earn through cryptocurrency trading, staking, and investment strategies.'),
('YouTube', 'Discover how to build a YouTube channel and monetize your content for steady income.');

-- Sample Guides
INSERT INTO guides (title, description, steps, top_platforms, tips, category_id) VALUES 
(
    'Getting Started with Freelancing on Fiverr',
    'Fiverr is one of the best platforms for beginners to start freelancing. From graphic design to writing, you can offer any skill and start earning quickly.',
    '1. Create a free account on Fiverr.com\n2. Set up a professional profile with your photo and bio\n3. Create your first Gig - describe your service clearly\n4. Set competitive prices (start low to get first reviews)\n5. Promote your gig on social media\n6. Deliver quality work on time\n7. Build up 5-star reviews to attract more clients',
    'Fiverr, Upwork, Freelancer.com, Toptal, PeoplePerHour',
    'Start with lower prices to get your first 10 reviews. After that, gradually raise your rates. Focus on one niche to become an expert.',
    1
),
(
    'How to Start Freelancing on Upwork',
    'Upwork is a premium freelancing platform great for professionals looking for long-term contracts and higher-paying clients.',
    '1. Sign up for a free Upwork account\n2. Complete your profile 100% - this is critical\n3. Take relevant skill tests to verify your abilities\n4. Write a compelling overview about your expertise\n5. Apply to jobs with personalized proposals\n6. Start with smaller projects to build your reputation\n7. Request feedback after every successful project',
    'Upwork, Fiverr, LinkedIn, Indeed, Remote.co',
    'Personalize every proposal you send. Never copy-paste generic messages. Read the job description carefully and mention specific details in your proposal.',
    1
),
(
    'Earning with Crypto: A Beginner''s Guide',
    'Cryptocurrency offers multiple ways to earn money - from trading to staking and yield farming. This guide covers the safest entry points for beginners.',
    '1. Learn the basics of blockchain and cryptocurrency\n2. Create an account on a trusted exchange (Binance or Coinbase)\n3. Verify your identity (KYC)\n4. Start with small investments - never risk more than you can lose\n5. Learn to read basic price charts\n6. Try spot trading with stable coins first\n7. Explore staking for passive income\n8. Keep your assets in a secure wallet',
    'Binance, Coinbase, Kraken, KuCoin, Trust Wallet',
    'Never invest money you cannot afford to lose. Start with well-known coins like Bitcoin and Ethereum. Always use two-factor authentication on your exchange accounts.',
    2
),
(
    'How to Make Money on YouTube',
    'YouTube allows creators to earn through ad revenue, sponsorships, memberships, and merchandise. Here is how to get started on your creator journey.',
    '1. Create a YouTube account and channel\n2. Choose a niche you are passionate about\n3. Plan your first 10 video ideas\n4. Invest in basic equipment (good microphone matters most)\n5. Upload consistently - at least once a week\n6. Optimize titles, descriptions and tags for search\n7. Reach 1000 subscribers and 4000 watch hours for monetization\n8. Apply for YouTube Partner Program\n9. Explore brand deals once you grow',
    'YouTube Studio, TubeBuddy, VidIQ, Canva, DaVinci Resolve',
    'Consistency beats perfection. Upload regularly even if your early videos are not perfect. Engage with your audience in comments to build a loyal community.',
    3
);

-- Sample Users (password: password123 for all)
INSERT INTO users (name, email, password) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Comments
INSERT INTO comments (user_id, guide_id, comment) VALUES
(1, 1, 'This guide really helped me get started on Fiverr! I got my first order within a week.'),
(2, 1, 'Great tips! I followed the advice about pricing and it worked perfectly.'),
(1, 3, 'Be careful with crypto, do your own research before investing. Good guide though!'),
(2, 4, 'Started my YouTube channel after reading this. Consistency is key!');
