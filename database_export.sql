-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: tdcoroots
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_users`
--

LOCK TABLES `admin_users` WRITE;
/*!40000 ALTER TABLE `admin_users` DISABLE KEYS */;
INSERT INTO `admin_users` VALUES (1,'Super Admin','admin@tdcoroots.com','$2y$10$gQkxcNmHpGufOFsNNCequeI8OF.8edMaWa5EEO5fumvcl3RiN4IjS','super_admin','2026-07-27 14:27:08');
/*!40000 ALTER TABLE `admin_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Mushroom Extracts','mushroom-extracts','Potent functional mushroom extracts for daily vitality.','cat-mushroom-extracts.jpg','active','2026-12-30 22:30:58'),(2,'Capsules & Supplements','capsules-supplements','Convenient natural capsules for everyday wellness.','cat-capsules-supplements.jpg','active','2026-12-30 22:30:58'),(3,'Herbal Tinctures','herbal-tinctures','Concentrated herbal tinctures for targeted support.','cat-herbal-tinctures.jpg','active','2026-12-30 22:30:58'),(4,'Wellness Teas','wellness-teas','Organic wellness teas blended with natural botanicals.','cat-wellness-teas.jpg','active','2026-12-30 22:30:58'),(5,'Skincare & Body','skincare-body','Natural skincare crafted with organic ingredients.','cat-skincare-body.jpg','active','2026-12-30 22:30:58');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `zip_code` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `zip_code` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 30.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `channel` enum('whatsapp','telegram') DEFAULT 'whatsapp',
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_primary` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (36,32,'placeholder-ashwagandha-root-complex-1.jpg',0,1),(37,37,'placeholder-calm-chamomile-lavender-tea-1.jpg',0,1),(38,30,'placeholder-chaga-antioxidant-powder-1.jpg',0,1),(39,29,'placeholder-cordyceps-energy-blend-1.jpg',0,1),(40,34,'placeholder-elderberry-immune-tincture-1.jpg',0,1),(41,36,'placeholder-golden-turmeric-wellness-tea-1.jpg',0,1),(42,27,'placeholder-lions-mane-extract-1.jpg',0,1),(43,33,'placeholder-magnesium-glycinate-capsules-1.jpg',0,1),(44,38,'placeholder-natural-glow-face-serum-1.jpg',0,1),(45,28,'placeholder-reishi-capsules-1.jpg',0,1),(46,39,'placeholder-soothing-body-balm-1.jpg',0,1),(47,31,'placeholder-turmeric-curcumin-capsules-1.jpg',0,1),(48,35,'placeholder-valerian-sleep-drops-1.jpg',0,1);
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product_id` (`product_id`),
  CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `usage_instructions` text DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `availability` enum('in_stock','out_of_stock','preorder') DEFAULT 'in_stock',
  `is_featured` tinyint(1) DEFAULT 0,
  `is_bestseller` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `sold_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (27,1,'Lion\'s Mane Extract','lions-mane-extract','Premium dual-extracted Lion\'s Mane for cognitive clarity and focus.','Our Lion\'s Mane Extract is crafted from 100% fruiting body mushrooms, dual-extracted to preserve both water and alcohol soluble compounds. Sustainably sourced and third-party tested for purity and potency.','Supports cognitive function\nEnhances memory & focus\nSupports nervous system health\nPromotes calm & mental clarity','Take 1ml (approx. 30 drops) under the tongue, 1-2 times daily, or as directed by your healthcare provider.','Organic Lion\'s Mane Fruiting Body Extract, Vegetable Glycerin, Purified Water',45.00,55.00,120,'in_stock',1,1,'active',NULL,0,218,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(28,1,'Reishi Capsules','reishi-capsules','Calming adaptogenic Reishi mushroom capsules for stress relief and immunity.','Reishi, known as the \"Mushroom of Immortality,\" is prized for its calming and immune-supporting properties. Our capsules are made from organically grown Reishi fruiting bodies, hot-water extracted for maximum bioavailability.','Supports immune health\nPromotes relaxation & better sleep\nAdaptogenic stress support\nRich in antioxidants','Take 2 capsules daily with food, or as directed by your healthcare provider.','Organic Reishi Mushroom Extract (10:1), Vegetable Cellulose Capsule',38.00,NULL,95,'in_stock',1,1,'active',NULL,0,176,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(29,1,'Cordyceps Energy Blend','cordyceps-energy-blend','Natural energy and stamina support with premium Cordyceps militaris.','Harness the ancient power of Cordyceps militaris, revered for centuries for boosting energy, stamina, and athletic performance. Grown organically and extracted for maximum potency.','Boosts natural energy levels\nSupports athletic performance\nEnhances oxygen utilization\nSupports respiratory health','Take 1 scoop (3g) daily mixed into water, smoothies, or coffee.','Organic Cordyceps Militaris Extract, Organic Maca Root',42.00,NULL,80,'in_stock',0,1,'active',NULL,0,134,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(30,1,'Chaga Antioxidant Powder','chaga-antioxidant-powder','Wild-harvested Chaga powder packed with natural antioxidants.','Sustainably wild-harvested Chaga from birch forests, ground into a fine powder and dual-extracted for potency. A daily ritual for antioxidant support and overall vitality.','Rich in antioxidants\nSupports immune function\nPromotes healthy skin\nNatural daily wellness support','Stir 1 teaspoon (2g) into hot water, coffee, or smoothies once daily.','Organic Chaga Mushroom Extract Powder',40.00,NULL,75,'in_stock',0,0,'active',NULL,0,61,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(31,2,'Turmeric Curcumin Capsules','turmeric-curcumin-capsules','High-potency turmeric with black pepper extract for enhanced absorption.','Our Turmeric Curcumin Capsules combine organic turmeric root with black pepper extract (piperine) to maximize absorption and deliver powerful anti-inflammatory support.','Supports joint health\nPowerful antioxidant properties\nSupports healthy inflammation response\nEnhanced absorption formula','Take 2 capsules daily with meals.','Organic Turmeric Root Extract (95% Curcuminoids), Black Pepper Extract, Vegetable Capsule',29.00,34.00,150,'in_stock',1,0,'active',NULL,0,98,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(32,2,'Ashwagandha Root Complex','ashwagandha-root-complex','Traditional adaptogen to help the body manage stress naturally.','Ashwagandha has been used for over 3,000 years in Ayurvedic medicine. Our KSM-66 grade root complex helps the body adapt to stress while supporting energy and vitality.','Reduces stress & anxiety\nSupports healthy cortisol levels\nBoosts energy & stamina\nSupports restful sleep','Take 1-2 capsules daily, preferably with food.','Organic Ashwagandha Root Extract (KSM-66), Vegetable Capsule',32.00,NULL,110,'in_stock',0,1,'active',NULL,0,143,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(33,2,'Magnesium Glycinate Capsules','magnesium-glycinate-capsules','Highly absorbable magnesium for rest, recovery, and muscle support.','Chelated magnesium glycinate for superior absorption and gentle digestion. Supports restful sleep, muscle recovery, and everyday calm.','Supports restful sleep\nAids muscle recovery\nGentle on the stomach\nSupports relaxation','Take 2 capsules in the evening with food or water.','Magnesium Glycinate, Vegetable Capsule',30.00,NULL,130,'in_stock',0,0,'active',NULL,0,77,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(34,3,'Elderberry Immune Tincture','elderberry-immune-tincture','Concentrated elderberry tincture to support seasonal immunity.','A concentrated blend of organic elderberries, echinacea, and raw honey crafted to give your immune system the natural support it needs, especially during seasonal changes.','Supports immune defense\nRich in antioxidants & vitamin C\nSoothes throat discomfort\nFast-acting liquid formula','Take 1 teaspoon (5ml) up to 3 times daily during immune challenges.','Organic Elderberry, Echinacea Root, Raw Honey, Vegetable Glycerin',26.00,NULL,70,'in_stock',1,0,'active',NULL,0,61,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(35,3,'Valerian Sleep Drops','valerian-sleep-drops','Gentle herbal tincture to promote deep, restful sleep naturally.','Our Valerian Sleep Drops blend time-honored herbs known for their calming properties, helping you unwind naturally and fall into deep, restorative sleep.','Promotes restful sleep\nCalms the nervous system\nNon-habit forming\nFast-absorbing liquid formula','Take 1ml under the tongue 30 minutes before bedtime.','Organic Valerian Root, Chamomile, Passionflower, Vegetable Glycerin',28.00,NULL,65,'in_stock',0,0,'active',NULL,0,47,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(36,4,'Golden Turmeric Wellness Tea','golden-turmeric-wellness-tea','Organic turmeric & ginger tea blend for daily wellness rituals.','A warming, golden blend of organic turmeric, ginger, and black pepper designed to become a soothing part of your daily wellness ritual.','Supports digestion\nAnti-inflammatory properties\nWarming & comforting\n100% organic ingredients','Steep 1 tea bag in hot water for 5-7 minutes. Enjoy 1-2 cups daily.','Organic Turmeric, Organic Ginger Root, Black Pepper, Organic Lemongrass',18.00,NULL,200,'in_stock',1,0,'active',NULL,0,210,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(37,4,'Calm Chamomile Lavender Tea','calm-chamomile-lavender-tea','Soothing chamomile and lavender tea to unwind after a long day.','This calming blend of organic chamomile and lavender is perfect for winding down in the evening, promoting relaxation and peaceful rest.','Promotes relaxation\nSupports better sleep\nCaffeine-free\nSoothing aroma','Steep 1 tea bag in hot water for 5 minutes. Best enjoyed before bedtime.','Organic Chamomile Flowers, Organic Lavender, Organic Lemon Balm',16.00,NULL,180,'in_stock',0,1,'active',NULL,0,156,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(38,5,'Natural Glow Face Serum','natural-glow-face-serum','Lightweight botanical serum for radiant, nourished skin.','Formulated with organic plant oils and mushroom-derived antioxidants, this lightweight serum absorbs quickly to leave skin glowing, hydrated, and visibly nourished.','Deeply hydrates skin\nRich in antioxidants\nEvens skin tone\nLightweight, non-greasy formula','Apply 3-4 drops to clean face and neck morning and night.','Organic Jojoba Oil, Reishi Extract, Vitamin E, Rosehip Oil',48.00,58.00,60,'in_stock',1,0,'active',NULL,0,72,'2026-12-30 22:31:11','2026-12-30 22:31:11'),(39,5,'Soothing Body Balm','soothing-body-balm','Rich, nourishing body balm crafted with organic botanicals.','A rich, deeply nourishing balm crafted with shea butter and organic botanical oils to soothe dry skin and leave you feeling silky smooth all day.','Deeply moisturizes\nSoothes dry & irritated skin\nAll-natural ingredients\nLong-lasting hydration','Massage a small amount onto skin as needed, focusing on dry areas.','Organic Shea Butter, Coconut Oil, Beeswax, Lavender Essential Oil',24.00,NULL,90,'in_stock',0,0,'active',NULL,0,55,'2026-12-30 22:31:11','2026-12-30 22:31:11');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'site_email','tdcoroots@gmail.com','2026-12-29 21:54:38','2026-08-11 19:21:57'),(2,'site_whatsapp','16815916310','2026-08-11 19:21:57','2026-08-11 19:21:57'),(3,'site_whatsapp_display','+1 (681) 591-6310','2026-08-11 19:22:58','2026-08-11 19:21:57'),(4,'site_telegram_username','Tdcoroots','2026-12-29 21:54:38','2026-08-11 19:21:57'),(5,'site_telegram_url','https://t.me/Tdcoroots','2026-12-29 21:54:38','2026-08-11 19:21:57'),(26,'site_facebook_url','','2026-08-11 19:27:15','2026-08-11 19:27:15'),(27,'site_instagram_url','','2026-08-11 19:27:15','2026-08-11 19:27:15');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(150) NOT NULL,
  `customer_location` varchar(150) DEFAULT NULL,
  `rating` tinyint(4) DEFAULT 5,
  `message` text NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (2,'David Chen','Toronto, Canada',5,'I\'ve tried many Reishi supplements, but this one actually works. I sleep better and feel calmer throughout the day.',NULL,'active','2026-07-27 14:27:09'),(3,'Sophia Martins','London, UK',5,'The customer service is incredible and ordering via WhatsApp was so convenient. My turmeric tea order arrived quickly!',NULL,'active','2026-07-27 14:27:09'),(4,'Michael John','Sydney, Australia',5,'Authentic, potent, and effective. You can tell these products are made with real care and quality sourcing.',NULL,'active','2026-07-27 14:27:09'),(6,'Kyle Johnson','New York, USA',5,'Tdcoroots\'s Lion\'s Mane extract has genuinely improved my focus at work. The quality is unmatched and it arrived beautifully packaged.',NULL,'active','2026-07-29 23:49:59');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30 23:31:30
