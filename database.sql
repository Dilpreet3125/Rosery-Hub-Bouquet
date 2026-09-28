-- Database: rosery_hub
CREATE DATABASE IF NOT EXISTS rosery_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rosery_hub;

-- Table structure for table `products`
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    product_slug VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    images JSON NOT NULL,
    description TEXT NOT NULL,
    care_guide TEXT NOT NULL,
    is_bestseller TINYINT(1) DEFAULT 0
);

CREATE TABLE admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    title VARCHAR(20) DEFAULT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    delivery_country VARCHAR(100) DEFAULT 'India',
    street_address VARCHAR(255) NOT NULL,
    house_apartment VARCHAR(255) NOT NULL,
    pincode VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) NOT NULL,
    alternate_phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    address_type VARCHAR(50) DEFAULT 'Home',
    address_tag VARCHAR(100) DEFAULT NULL,
    special_message TEXT DEFAULT NULL,
    delivery_date VARCHAR(50) DEFAULT NULL,
    handling_fee DECIMAL(10,2) DEFAULT '25.00',
    cart_json TEXT DEFAULT NULL,
    total_amount DECIMAL(10,2) DEFAULT '0.00',
    payment_method VARCHAR(100) DEFAULT 'Cash on Delivery',
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE saved_addresses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    title VARCHAR(20) DEFAULT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    street_address VARCHAR(255) NOT NULL,
    house_apartment VARCHAR(255) NOT NULL,
    pincode VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) NOT NULL,
    alternate_phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    address_type VARCHAR(50) DEFAULT 'Home',
    address_tag VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    subject TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



-- Dumping data for table `products`
INSERT IGNORE INTO products (product_slug, title, price, images, description, care_guide, is_bestseller) VALUES
('peach', 'Peach Roses Bouquet', 799, '["images/peach1.jpg", "images/peac.jpg", "images/peachhh.jpg"]', 'Delicate peach roses expressing sincerity and gratitude. A gentle and warm gift for family, friends, or colleagues.', 'Keep blossoms dry. Display in a cool area for longer life.', 0),
('pink', 'Pink Roses Bouquet', 765, '["images/p.jpg", "images/dd.jpg", "images/dp.jpg"]', 'A soft and romantic collection of pink roses, symbolizing grace and joy. Perfect for birthdays, anniversaries, or simply to brighten someone''s day.', 'Trim stems at 45° angle. Change water every 2 days. Keep in a cool spot.', 1),
('white', 'White Roses Bouquet', 715, '["images/white.jpg", "images/whitee.jpg", "images/w1.jpg"]', 'Purity and innocence captured in a bouquet of fresh white roses. An elegant choice for weddings, sympathy, or a peaceful home decor.', 'Maintain fresh water level. Remove any submerged leaves. Avoid direct heat.', 1),
('red', 'Red Roses Arrangement', 820, '["images/red1.jpg", "images/rose.jpg", "images/rose4.jpg"]', 'A stunning arrangement of deep red roses, the ultimate symbol of love and passion. Hand-picked for their vibrant color and velvety texture.', 'Cut stems underwater. Use flower food if provided. Keep away from ripening fruit.', 1),
('green', 'Rare Green Roses', 1050, '["images/gg.avif", "images/g.avif", "images/g1.webp"]', 'Uniquely striking green roses that represent harmony and fertility. A rare and memorable gift for someone who appreciates the extraordinary.', 'Misting petals occasionally helps. Ensure the vase is thoroughly cleaned.', 0),
('blue', 'Mystic Blue Roses', 1120, '["images/blu.jpg", "images/bl.jpg", "images/blue.avif"]', 'Enchanting blue roses that evoke mystery and the unattainable. A perfect gift for a secret admirer or someone truly special.', 'Keep in distilled water for best color retention. Avoid touching petals.', 1),
('heart', 'Heart-Shaped Red Roses', 1599, '["images/HeartShapeArrangementofRoses-1770276510229.webp", "images/heart.webp", "images/slide.1.jpg"]', 'An exquisite heart-shaped arrangement of premium red roses. Designed to make a grand romantic statement on anniversaries or Valentine''s Day.', 'Check oasis foam daily for moisture. Add water to the center of the heart.', 1),
('mix', 'Vibrant Mix Roses', 959, '["images/mi.jpg", "images/m.jpg", "images/mx.jpg"]', 'A celebration of color! This bouquet features a lively mix of our freshest seasonal roses, bringing cheer to any occasion.', 'Different colors may have different life spans; remove wilted ones to keep others fresh.', 0),
('classic', 'Classic Brown Roses', 1019, '["images/br1.jpg", "images/brown.jpg", "images/br.webp"]', 'The timeless choice. 12 or more premium long-stemmed brown roses wrapped elegantly to convey your deepest emotions.', 'Re-trim stems every 3 days. Use a clean vase to prevent bacteria growth.', 0),
('yellow', 'Joyful Yellow Roses', 899, '["images/yellow.jpg", "images/ylow.webp", "images/y.jpg"]', 'Bright and cheery yellow roses symbolizing friendship and happiness. Guaranteed to bring a smile to anyone''s face.', 'Yellow roses prefer slightly warmer water initially. Keep in a bright, indirectly lit area.', 0),
('lavender', 'Lavender Roses Bouquet', 1299, '["images/ll.jpg", "images/lv.jpg", "images/l.jpg"]', 'Rare lavender roses that signify enchantment and "love at first sight." A sophisticated choice with a subtle, sweet fragrance.', 'Avoid heavy drafts. Lavender varieties are delicate; handle with extra care.', 1),
('orange', 'Orange Roses Bouquet', 820, '["images/orange.jpg", "images/o1.jpg", "images/orangee.jpg"]', 'Fiery orange roses representing enthusiasm and energy. A bold way to say "I''m proud of you" or "Good luck!"', 'Change water daily. Prune any leaves that fall into the water.', 0),
('babypink', 'Baby Pink Roses', 849, '["images/bpink.jpg", "images/pinky.jpg", "images/ppinkk.jpg"]', 'Sweet and soft baby pink roses, perfect for new beginnings, baby showers, or showing gentle affection.', 'Standard rose care applies. Keep in moderate room temperature.', 0),
('redwhite', 'Red & White Roses Bouquet', 1035, '["images/special.jpg", "images/rw.jpg", "images/rww.jpg"]', 'A stunning combination of red and white roses, representing unity and lasting love. Ideal for weddings and anniversaries.', 'Remove any wilting petals immediately to keep the bouquet looking fresh.', 0),
('pinkred', 'Pink & Red Roses', 949, '["images/ppr.jpg", "images/mix.jpg", "images/rp.jpg"]', 'A passionate blend of pink and red roses, combining grace with deep affection. A vibrant gift for someone you adore.', 'Monitor water levels closely as mixed bouquets can be thirsty.', 0);

-- Table structure for table `reviews`
CREATE TABLE IF NOT EXISTS reviews (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    product_id VARCHAR(50) NOT NULL,
    user_id VARCHAR(50) NOT NULL,
    rating INT(1) NOT NULL,
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO admins (username, email, password_hash)
VALUES ('admin', 'admin@roseryhub.com', '$2y$10$jyheckpuTRDiRxx9jIOFn.tTSmuCkv93GUlorCnsAJ62f1aROu0GC');