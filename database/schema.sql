-- Tdcoroots E-commerce Database Schema
CREATE DATABASE IF NOT EXISTS tdcoroots CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tdcoroots;

-- ==========================================================
-- Admin Users
-- ==========================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: email admin@tdcoroots.com / password: Admin@123
INSERT INTO admin_users (name, email, password, role) VALUES
('Super Admin', 'admin@tdcoroots.com', '$2y$10$gQkxcNmHpGufOFsNNCequeI8OF.8edMaWa5EEO5fumvcl3RiN4IjS', 'super_admin')
ON DUPLICATE KEY UPDATE email=email;

-- ==========================================================
-- Categories
-- ==========================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- Products
-- ==========================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    short_description VARCHAR(500),
    description TEXT,
    benefits TEXT,
    usage_instructions TEXT,
    ingredients TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    compare_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    availability ENUM('in_stock','out_of_stock','preorder') DEFAULT 'in_stock',
    is_featured TINYINT(1) DEFAULT 0,
    is_bestseller TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    views INT DEFAULT 0,
    sold_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_primary TINYINT(1) DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- Customers
-- ==========================================================
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(50),
    country VARCHAR(100),
    state VARCHAR(100),
    city VARCHAR(100),
    address TEXT,
    zip_code VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- Orders
-- ==========================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    customer_id INT,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(50),
    country VARCHAR(100),
    state VARCHAR(100),
    city VARCHAR(100),
    address TEXT,
    zip_code VARCHAR(30),
    notes TEXT,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 30,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    channel ENUM('whatsapp','telegram') DEFAULT 'whatsapp',
    status ENUM('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ==========================================================
-- Testimonials
-- ==========================================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    customer_location VARCHAR(150),
    rating TINYINT DEFAULT 5,
    message TEXT NOT NULL,
    avatar VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- Newsletter Subscribers
-- ==========================================================
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- PHP Sessions (serverless session storage, e.g. Vercel)
-- ==========================================================
CREATE TABLE IF NOT EXISTS php_sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    data MEDIUMBLOB,
    touched INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

-- ==========================================================
-- Contact Messages
-- ==========================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================================
-- Seed Data: Categories
-- ==========================================================
INSERT INTO categories (name, slug, description, status) VALUES
('Mushroom Extracts', 'mushroom-extracts', 'Potent functional mushroom extracts for daily vitality.', 'active'),
('Capsules & Supplements', 'capsules-supplements', 'Convenient natural capsules for everyday wellness.', 'active'),
('Herbal Tinctures', 'herbal-tinctures', 'Concentrated herbal tinctures for targeted support.', 'active'),
('Wellness Teas', 'wellness-teas', 'Organic wellness teas blended with natural botanicals.', 'active'),
('Skincare & Body', 'skincare-body', 'Natural skincare crafted with organic ingredients.', 'active')
ON DUPLICATE KEY UPDATE name=name;

-- ==========================================================
-- Seed Data: Products
-- ==========================================================
INSERT INTO products (category_id, name, slug, short_description, description, benefits, usage_instructions, ingredients, price, compare_price, stock, availability, is_featured, is_bestseller, status, sold_count) VALUES
(1, "Lion's Mane Extract", 'lions-mane-extract', 'Premium dual-extracted Lion''s Mane for cognitive clarity and focus.', 'Our Lion''s Mane Extract is crafted from 100% fruiting body mushrooms, dual-extracted to preserve both water and alcohol soluble compounds. Sustainably sourced and third-party tested for purity and potency.', 'Supports cognitive function\nEnhances memory & focus\nSupports nervous system health\nPromotes calm & mental clarity', 'Take 1ml (approx. 30 drops) under the tongue, 1-2 times daily, or as directed by your healthcare provider.', "Organic Lion's Mane Fruiting Body Extract, Vegetable Glycerin, Purified Water", 45.00, 55.00, 120, 'in_stock', 1, 1, 'active', 218),
(1, 'Reishi Capsules', 'reishi-capsules', 'Calming adaptogenic Reishi mushroom capsules for stress relief and immunity.', 'Reishi, known as the "Mushroom of Immortality," is prized for its calming and immune-supporting properties. Our capsules are made from organically grown Reishi fruiting bodies, hot-water extracted for maximum bioavailability.', 'Supports immune health\nPromotes relaxation & better sleep\nAdaptogenic stress support\nRich in antioxidants', 'Take 2 capsules daily with food, or as directed by your healthcare provider.', 'Organic Reishi Mushroom Extract (10:1), Vegetable Cellulose Capsule', 38.00, NULL, 95, 'in_stock', 1, 1, 'active', 176),
(1, 'Cordyceps Energy Blend', 'cordyceps-energy-blend', 'Natural energy and stamina support with premium Cordyceps militaris.', 'Harness the ancient power of Cordyceps militaris, revered for centuries for boosting energy, stamina, and athletic performance. Grown organically and extracted for maximum potency.', 'Boosts natural energy levels\nSupports athletic performance\nEnhances oxygen utilization\nSupports respiratory health', 'Take 1 scoop (3g) daily mixed into water, smoothies, or coffee.', 'Organic Cordyceps Militaris Extract, Organic Maca Root', 42.00, NULL, 80, 'in_stock', 0, 1, 'active', 134),
(1, 'Chaga Antioxidant Powder', 'chaga-antioxidant-powder', 'Wild-harvested Chaga powder packed with natural antioxidants.', 'Sustainably wild-harvested Chaga from birch forests, ground into a fine powder and dual-extracted for potency. A daily ritual for antioxidant support and overall vitality.', 'Rich in antioxidants\nSupports immune function\nPromotes healthy skin\nNatural daily wellness support', 'Stir 1 teaspoon (2g) into hot water, coffee, or smoothies once daily.', 'Organic Chaga Mushroom Extract Powder', 40.00, NULL, 75, 'in_stock', 0, 0, 'active', 61),
(2, 'Turmeric Curcumin Capsules', 'turmeric-curcumin-capsules', 'High-potency turmeric with black pepper extract for enhanced absorption.', 'Our Turmeric Curcumin Capsules combine organic turmeric root with black pepper extract (piperine) to maximize absorption and deliver powerful anti-inflammatory support.', 'Supports joint health\nPowerful antioxidant properties\nSupports healthy inflammation response\nEnhanced absorption formula', 'Take 2 capsules daily with meals.', 'Organic Turmeric Root Extract (95% Curcuminoids), Black Pepper Extract, Vegetable Capsule', 29.00, 34.00, 150, 'in_stock', 1, 0, 'active', 98),
(2, 'Ashwagandha Root Complex', 'ashwagandha-root-complex', 'Traditional adaptogen to help the body manage stress naturally.', 'Ashwagandha has been used for over 3,000 years in Ayurvedic medicine. Our KSM-66 grade root complex helps the body adapt to stress while supporting energy and vitality.', 'Reduces stress & anxiety\nSupports healthy cortisol levels\nBoosts energy & stamina\nSupports restful sleep', 'Take 1-2 capsules daily, preferably with food.', 'Organic Ashwagandha Root Extract (KSM-66), Vegetable Capsule', 32.00, NULL, 110, 'in_stock', 0, 1, 'active', 143),
(2, 'Magnesium Glycinate Capsules', 'magnesium-glycinate-capsules', 'Highly absorbable magnesium for rest, recovery, and muscle support.', 'Chelated magnesium glycinate for superior absorption and gentle digestion. Supports restful sleep, muscle recovery, and everyday calm.', 'Supports restful sleep\nAids muscle recovery\nGentle on the stomach\nSupports relaxation', 'Take 2 capsules in the evening with food or water.', 'Magnesium Glycinate, Vegetable Capsule', 30.00, NULL, 130, 'in_stock', 0, 0, 'active', 77),
(3, 'Elderberry Immune Tincture', 'elderberry-immune-tincture', 'Concentrated elderberry tincture to support seasonal immunity.', 'A concentrated blend of organic elderberries, echinacea, and raw honey crafted to give your immune system the natural support it needs, especially during seasonal changes.', 'Supports immune defense\nRich in antioxidants & vitamin C\nSoothes throat discomfort\nFast-acting liquid formula', 'Take 1 teaspoon (5ml) up to 3 times daily during immune challenges.', 'Organic Elderberry, Echinacea Root, Raw Honey, Vegetable Glycerin', 26.00, NULL, 70, 'in_stock', 0, 0, 'active', 61),
(3, 'Valerian Sleep Drops', 'valerian-sleep-drops', 'Gentle herbal tincture to promote deep, restful sleep naturally.', 'Our Valerian Sleep Drops blend time-honored herbs known for their calming properties, helping you unwind naturally and fall into deep, restorative sleep.', 'Promotes restful sleep\nCalms the nervous system\nNon-habit forming\nFast-absorbing liquid formula', 'Take 1ml under the tongue 30 minutes before bedtime.', 'Organic Valerian Root, Chamomile, Passionflower, Vegetable Glycerin', 28.00, NULL, 65, 'in_stock', 0, 0, 'active', 47),
(4, 'Golden Turmeric Wellness Tea', 'golden-turmeric-wellness-tea', 'Organic turmeric & ginger tea blend for daily wellness rituals.', 'A warming, golden blend of organic turmeric, ginger, and black pepper designed to become a soothing part of your daily wellness ritual.', 'Supports digestion\nAnti-inflammatory properties\nWarming & comforting\n100% organic ingredients', 'Steep 1 tea bag in hot water for 5-7 minutes. Enjoy 1-2 cups daily.', 'Organic Turmeric, Organic Ginger Root, Black Pepper, Organic Lemongrass', 18.00, NULL, 200, 'in_stock', 1, 0, 'active', 210),
(4, 'Calm Chamomile Lavender Tea', 'calm-chamomile-lavender-tea', 'Soothing chamomile and lavender tea to unwind after a long day.', 'This calming blend of organic chamomile and lavender is perfect for winding down in the evening, promoting relaxation and peaceful rest.', 'Promotes relaxation\nSupports better sleep\nCaffeine-free\nSoothing aroma', 'Steep 1 tea bag in hot water for 5 minutes. Best enjoyed before bedtime.', 'Organic Chamomile Flowers, Organic Lavender, Organic Lemon Balm', 16.00, NULL, 180, 'in_stock', 0, 1, 'active', 156),
(5, 'Natural Glow Face Serum', 'natural-glow-face-serum', 'Lightweight botanical serum for radiant, nourished skin.', 'Formulated with organic plant oils and mushroom-derived antioxidants, this lightweight serum absorbs quickly to leave skin glowing, hydrated, and visibly nourished.', 'Deeply hydrates skin\nRich in antioxidants\nEvens skin tone\nLightweight, non-greasy formula', 'Apply 3-4 drops to clean face and neck morning and night.', 'Organic Jojoba Oil, Reishi Extract, Vitamin E, Rosehip Oil', 48.00, 58.00, 60, 'in_stock', 1, 0, 'active', 72),
(5, 'Soothing Body Balm', 'soothing-body-balm', 'Rich, nourishing body balm crafted with organic botanicals.', 'A rich, deeply nourishing balm crafted with shea butter and organic botanical oils to soothe dry skin and leave you feeling silky smooth all day.', 'Deeply moisturizes\nSoothes dry & irritated skin\nAll-natural ingredients\nLong-lasting hydration', 'Massage a small amount onto skin as needed, focusing on dry areas.', 'Organic Shea Butter, Coconut Oil, Beeswax, Lavender Essential Oil', 24.00, NULL, 90, 'in_stock', 0, 0, 'active', 55)
ON DUPLICATE KEY UPDATE name=name;

-- Seed product images (placeholder paths — replace with real uploads via admin)
INSERT INTO product_images (product_id, image_path, sort_order, is_primary)
SELECT id, CONCAT('placeholder-', slug, '-1.jpg'), 0, 1 FROM products
ON DUPLICATE KEY UPDATE image_path=image_path;

-- ==========================================================
-- Seed Data: Testimonials
-- ==========================================================
INSERT INTO testimonials (customer_name, customer_location, rating, message, status) VALUES
('Amara Johnson', 'New York, USA', 5, 'Tdcoroots''s Lion''s Mane extract has genuinely improved my focus at work. The quality is unmatched and it arrived beautifully packaged.', 'active'),
('David Chen', 'Toronto, Canada', 5, 'I''ve tried many Reishi supplements, but this one actually works. I sleep better and feel calmer throughout the day.', 'active'),
('Sophia Martins', 'London, UK', 5, 'The customer service is incredible and ordering via WhatsApp was so convenient. My turmeric tea order arrived quickly!', 'active'),
('Michael Osei', 'Lagos, Nigeria', 5, 'Authentic, potent, and effective. You can tell these products are made with real care and quality sourcing.', 'active')
ON DUPLICATE KEY UPDATE customer_name=customer_name;
