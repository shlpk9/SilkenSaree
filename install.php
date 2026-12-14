<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ezee Racks — Database Installer</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:#f4f5f7;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.wrap{background:#fff;border-radius:14px;box-shadow:0 8px 40px rgba(0,0,0,.12);width:100%;max-width:680px;overflow:hidden}
.top{background:linear-gradient(135deg,#922b21,#c0392b);padding:2rem;text-align:center;color:#fff}
.top h1{font-size:1.6rem;font-weight:700;letter-spacing:.5px;margin-bottom:.3rem}
.top p{font-size:.85rem;opacity:.75}
.body{padding:2rem}
.step{display:flex;gap:1rem;align-items:flex-start;padding:.9rem 1rem;border-radius:8px;margin-bottom:.75rem;font-size:.88rem;border:1.5px solid}
.step-ok  {background:#d1fae5;border-color:#6ee7b7;color:#065f46}
.step-err {background:#fee2e2;border-color:#fca5a5;color:#991b1b}
.step-info{background:#dbeafe;border-color:#93c5fd;color:#1e40af}
.step-warn{background:#fef9c3;border-color:#fde68a;color:#854d0e}
.step-ico{font-size:1.2rem;flex-shrink:0;margin-top:1px}
.step strong{display:block;font-weight:700;margin-bottom:2px}
.step code{font-family:monospace;font-size:.8rem;background:rgba(0,0,0,.08);padding:.1rem .4rem;border-radius:3px}
.btn{display:inline-block;padding:.85rem 2rem;border-radius:8px;font-size:.95rem;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:all .2s;margin-top:1.2rem}
.btn-red{background:#c0392b;color:#fff}
.btn-red:hover{background:#922b21}
.btn-green{background:#059669;color:#fff}
.btn-green:hover{background:#047857}
.form-box{background:#f8f8f8;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;border:1.5px solid #e5e7eb}
.fg{margin-bottom:1rem}
.fg label{display:block;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#374151;margin-bottom:.4rem}
.fg input{width:100%;padding:.65rem .9rem;border:1.5px solid #e5e7eb;border-radius:6px;font-size:.88rem;outline:none;transition:border-color .2s}
.fg input:focus{border-color:#c0392b;box-shadow:0 0 0 3px rgba(192,57,43,.1)}
.fg small{font-size:.72rem;color:#9ca3af;margin-top:.3rem;display:block}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
hr{border:none;border-top:1px solid #e5e7eb;margin:1.5rem 0}
</style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <h1>🔧 Ezee Racks — Database Installer</h1>
    <p>This will create all required tables and seed your database with default data.</p>
  </div>
  <div class="body">

<?php
// ── LOCK: delete install.php after successful install ─────────
$lockFile = __DIR__ . '/install.lock';
// Allow re-run with ?upgrade=1 even if locked
if (file_exists($lockFile) && !isset($_GET['upgrade'])) {
    echo '<div class="step step-warn"><span class="step-ico">🔒</span><div><strong>Installer Already Run</strong>
    The installer ran before. <a href="?upgrade=1" style="color:#c0392b;font-weight:700">Click here to run upgrade</a> (adds new columns/tables to existing database).</div></div>';
    echo '<a href="index.php" class="btn btn-red" style="margin-right:.5rem">Go to Website →</a>';
    echo '<a href="?upgrade=1" class="btn btn-green">Run Upgrade →</a>';
    echo '</div></div></body></html>';
    exit;
}

// ── FORM ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Read current db.php values
    $dbFile = __DIR__ . '/includes/db.php';
    $cur = ['host'=>'localhost','name'=>'ezee_racks','user'=>'root','pass'=>'','port'=>'3306'];
    if (file_exists($dbFile)) {
        $c = file_get_contents($dbFile);
        foreach (['host','name','user','pass','port'] as $k) {
            if (preg_match("/define\('DB_".strtoupper($k)."',\s*'([^']*)'\)/", $c, $m)) $cur[$k] = $m[1];
        }
    }
    ?>
    <p style="font-size:.88rem;color:#555;margin-bottom:1.5rem;line-height:1.7">
      Enter your MySQL credentials below. The installer will create the <code>ezee_racks</code> database,
      all tables, and seed them with your product and content data. It also updates <code>includes/db.php</code> automatically.
    </p>
    <div class="form-box">
      <form method="POST">
        <div class="form-row">
          <div class="fg">
            <label>DB Host</label>
            <input type="text" name="db_host" value="<?= htmlspecialchars($cur['host']) ?>" required>
            <small>Usually <strong>localhost</strong></small>
          </div>
          <div class="fg">
            <label>DB Port</label>
            <input type="text" name="db_port" value="<?= htmlspecialchars($cur['port']) ?>">
            <small>Default: <strong>3306</strong></small>
          </div>
        </div>
        <div class="fg">
          <label>Database Name</label>
          <input type="text" name="db_name" value="<?= htmlspecialchars($cur['name']) ?>" required>
          <small>Will be created if it doesn't exist</small>
        </div>
        <div class="form-row">
          <div class="fg">
            <label>MySQL Username</label>
            <input type="text" name="db_user" value="<?= htmlspecialchars($cur['user']) ?>" required>
          </div>
          <div class="fg">
            <label>MySQL Password</label>
            <input type="password" name="db_pass" value="" placeholder="Leave blank if none">
          </div>
        </div>
        <button type="submit" class="btn btn-red" style="width:100%">🚀 Install Database Now</button>
      </form>
    </div>
    <div class="step step-warn">
      <span class="step-ico">⚠️</span>
      <div><strong>Security Notice</strong>Delete or rename <code>install.php</code> after installation. The installer locks itself automatically after success.</div>
    </div>
    <?php
    echo '</div></div></body></html>';
    exit;
}

// ── PROCESS INSTALL ───────────────────────────────────────────
$host = trim($_POST['db_host'] ?? 'localhost');
$port = trim($_POST['db_port'] ?? '3306');
$name = trim($_POST['db_name'] ?? 'ezee_racks');
$user = trim($_POST['db_user'] ?? 'root');
$pass = $_POST['db_pass'] ?? '';

$ok   = true;
$done = [];

function step(string $type, string $title, string $detail = ''): void {
    $icons = ['ok'=>'✅','err'=>'❌','info'=>'ℹ️','warn'=>'⚠️'];
    echo "<div class='step step-$type'><span class='step-ico'>{$icons[$type]}</span>";
    echo "<div><strong>".htmlspecialchars($title)."</strong>";
    if ($detail) echo "<span>".htmlspecialchars($detail)."</span>";
    echo "</div></div>\n";
    flush();
}

// 1. Connect (no DB selected yet)
try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    step('ok','Connected to MySQL',"Host: $host:$port  User: $user");
} catch (PDOException $e) {
    step('err','MySQL Connection Failed', $e->getMessage());
    echo '</div></div></body></html>'; exit;
}

// 2. Create database
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$name`");
    step('ok',"Database '$name' ready");
} catch (PDOException $e) {
    step('err','Could not create database', $e->getMessage());
    echo '</div></div></body></html>'; exit;
}

// 3. Create all tables + seed
$sql = <<<'EZSQL'

-- Upgrade existing tables: add missing columns (safe, ignored if already exists)
SET @dbname = DATABASE();
SET @prod_img = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@dbname AND TABLE_NAME='products' AND COLUMN_NAME='image_path');
SET @cat_img  = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@dbname AND TABLE_NAME='categories' AND COLUMN_NAME='image_path');
SET @cat_slug = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@dbname AND TABLE_NAME='categories' AND COLUMN_NAME='slug');
SET @prod_slug= (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@dbname AND TABLE_NAME='products' AND COLUMN_NAME='slug');

SET @s1 = IF(@prod_img=0, 'ALTER TABLE `products` ADD COLUMN `image_path` VARCHAR(300) NOT NULL DEFAULT \'\'', 'SELECT 1');
SET @s2 = IF(@cat_img=0,  'ALTER TABLE `categories` ADD COLUMN `image_path` VARCHAR(300) NOT NULL DEFAULT \'\'', 'SELECT 1');
SET @s3 = IF(@cat_slug=0, 'ALTER TABLE `categories` ADD COLUMN `slug` VARCHAR(90) NOT NULL DEFAULT \'\'', 'SELECT 1');
SET @s4 = IF(@prod_slug=0,'ALTER TABLE `products` ADD COLUMN `slug` VARCHAR(160) NOT NULL DEFAULT \'\'', 'SELECT 1');

PREPARE st1 FROM @s1; EXECUTE st1; DEALLOCATE PREPARE st1;
PREPARE st2 FROM @s2; EXECUTE st2; DEALLOCATE PREPARE st2;
PREPARE st3 FROM @s3; EXECUTE st3; DEALLOCATE PREPARE st3;
PREPARE st4 FROM @s4; EXECUTE st4; DEALLOCATE PREPARE st4;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL,
  `icon` VARCHAR(10) NOT NULL DEFAULT '⚙️',
  `description` TEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `client_logos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `image_path` VARCHAR(300) NOT NULL DEFAULT '',
  `website_url` VARCHAR(300) NOT NULL DEFAULT '#',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `services` (`title`,`icon`,`description`,`sort_order`) VALUES
  ('Free Site Survey','📐','Our engineers visit your premises, measure the space, and design the ideal rack layout completely free.',1),
  ('Custom Manufacturing','🏭','Every rack is fabricated in-house to your exact specs using IS-certified steel.',2),
  ('Professional Installation','🔧','Trained installation teams across 50+ cities, completing projects on time.',3),
  ('Design and Planning','✏️','Full rack layout design service using CAD to optimise every square metre.',4),
  ('After-Sales Support','💬','Spare parts and modifications available long after your project is delivered.',5),
  ('Pan-India Delivery','🚚','We deliver and install storage solutions across all major cities in India.',6);

INSERT IGNORE INTO `client_logos` (`name`,`website_url`,`sort_order`) VALUES
  ('FreshMart Supermarkets','#',1),('HealthFirst Pharmacy','#',2),
  ('Mega Warehousing','#',3),('Apollo Distribution','#',4),
  ('GreenBasket Organics','#',5),('Vintage Vines','#',6);

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_val` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `settings` (`setting_key`,`setting_val`) VALUES
  ('site_name','Ezee Racks'),('tagline','Manufacturer & Distributor of Storage Racks'),
  ('email','info@ezeeracks.com'),('phone','+91 98765 43210'),('phone2','+91 91234 56789'),
  ('whatsapp','919876543210'),('address','123 Industrial Estate, Peenya, Bengaluru - 560058, Karnataka, India'),
  ('hours','Mon-Sat 9:00 AM - 6:00 PM'),('facebook','#'),('instagram','#'),('linkedin','#'),('youtube','#'),
  ('hero_heading','Built Strong. Stored Right.'),('hero_badge','ISO Certified . Since 2005'),
  ('hero_sub','India premier manufacturer and distributor of storage rack systems for supermarkets, pharmacies, wine shops, warehouses and institutions.'),
  ('about_heading','Built on Trust, Steel and Service'),
  ('about_text','Founded in 2005, Ezee Racks is one of South India most trusted manufacturers and distributors of storage rack systems.'),
  ('about_text2','We serve clients across warehousing, retail, pharmaceutical, hospitality, and education sectors.'),
  ('services_heading','Our Services'),('services_limit','4'),
  ('stats_projects','500'),('stats_years','18'),('stats_cities','50'),('stats_clients','1000');

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL UNIQUE,
  `slug` VARCHAR(90) NOT NULL DEFAULT '',
  `icon` VARCHAR(10) NOT NULL DEFAULT '📦',
  `tagline` VARCHAR(120) NOT NULL DEFAULT '',
  `description` TEXT NOT NULL,
  `image_path` VARCHAR(300) NOT NULL DEFAULT '',
  `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `categories` (`name`,`slug`,`icon`,`tagline`,`description`,`image_path`,`sort_order`) VALUES
  ('Super Market Racks','supermarket','🛒','Retail-Ready Shelving','Gondola units, display systems, glass shelves and promotional end-caps that drive sales.','assets/images/industries/supermarket.jpg',1),
  ('Hyper Mart Racks','hypermart','🏪','Large Format Retail','Heavy-duty gondola and display systems for hypermarkets and large-format retail stores.','assets/images/products/supermarket-full-setup.jpg',2),
  ('Pharmacy Racks','pharmacy','💊','Hygienic and Compliant','Sterile stainless-steel racks and adjustable wall shelving for pharmaceutical storage.','assets/images/industries/pharmacy.jpg',3),
  ('WineShop Racks','wineshop','🍷','Elegant Bottle Storage','Custom wine display racks in steel and wood, safe, beautiful, and scalable.','assets/images/industries/retail.jpg',4),
  ('Warehouse Racks','warehouse','🏭','Heavy-Duty Industrial','Pallet racks, cantilever systems, and mezzanine floors for maximum industrial storage.','assets/images/industries/warehouse.jpg',5),
  ('Institution Racks','institution','📚','Schools and Libraries','Safe, durable shelving for schools, colleges, and libraries.','assets/images/industries/schools.jpg',6);

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `icon` VARCHAR(10) NOT NULL DEFAULT '🔩',
  `short_desc` VARCHAR(300) NOT NULL DEFAULT '',
  `description` TEXT NOT NULL,
  `features` TEXT NOT NULL,
  `image_path` VARCHAR(300) NOT NULL DEFAULT '',
  `material` VARCHAR(100) NOT NULL DEFAULT '',
  `finish` VARCHAR(100) NOT NULL DEFAULT '',
  `load_capacity` VARCHAR(100) NOT NULL DEFAULT '',
  `warranty` VARCHAR(60) NOT NULL DEFAULT '3 Years',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`icon`,`short_desc`,`features`,`image_path`,`material`,`finish`,`load_capacity`,`warranty`,`is_featured`,`sort_order`,`description`) VALUES
(1,'Gondola Shelving Racks','gondola-shelving','🛒','Double-sided gondola shelving to maximise product visibility.','Double-sided display|Custom heights 1.2m-2.4m|RAL colour matching|End-cap promotional units|Pegboard and wire mesh shelves','assets/images/products/supermarket-gondola-racks.jpg','MS Steel','Powder Coat','Up to 400 kg/shelf','3 Years',1,1,'Gondola Rack systems are the backbone of modern retail with double-sided units maximising floor-space.'),
(1,'Wall Bay Shelving','wall-bay-shelving','🏪','Wall-mounted single-sided shelving for perimeter display.','Single-sided wall mount|Adjustable shelves|Glass or steel shelf options|Price tag channels|Back panel options','assets/images/products/glass-shelf-racks.jpg','MS Steel','Powder Coat','Up to 350 kg/shelf','3 Years',0,2,'Wall Bay Shelving maximises perimeter space in any retail store with clean product display.'),
(1,'Vegetable and Fruit Racks','vegetable-fruit-racks','🥦','SS tray racks for fresh produce display, hygienic and easy to clean.','SS 304 trays|Angled display shelves|Easy-clean surfaces|Moisture resistant|Custom bay widths','assets/images/products/ss-tray-vegetable-racks.jpg','Stainless Steel','Mirror Polish','Up to 300 kg/shelf','5 Years',1,3,'Designed for fresh produce sections with angled stainless steel trays for perfect display.'),
(2,'Heavy Gondola Systems','heavy-gondola-systems','🏪','Extra-heavy-duty gondola for hypermarket volumes, wide bays, strong shelves.','Extra-wide bays up to 1.8m|Heavy-duty uprights|Full-height 2.4m system|Integrated lighting rails|Bulk-buy display','assets/images/products/supermarket-full-setup.jpg','Heavy MS Steel','Powder Coat','Up to 600 kg/shelf','5 Years',1,4,'Heavy Gondola Systems handle demanding volumes of hypermarkets and large format stores.'),
(2,'Orange Rack Display System','orange-rack-display','🔶','Branded orange rack systems for modern hypermart aesthetics, glass shelves, bright uprights.','Orange powder-coat uprights|Glass shelf panels|LED under-shelf lighting|Modular design|Custom bay configurations','assets/images/products/supermarket-orange-racks.jpg','MS Steel','Orange Powder Coat and Glass','Up to 400 kg/shelf','3 Years',0,5,'The Orange Rack Display System brings modern retail aesthetics with branded colour and glass shelving.'),
(3,'Pharmaceutical Wall Racks','pharma-wall-racks','💊','Clean, adjustable wall shelving for pharmacies, hygienic surfaces and compliant layout.','Adjustable shelf heights|Easy-clean surfaces|Multiple colour options|CDSCO-compliant layout|Anti-corrosion coating','assets/images/products/pharmacy-wall-racks.jpg','MS Steel','Powder Coat','Up to 200 kg/shelf','3 Years',1,6,'Designed for Indian pharmacies with adjustable shelves for any medicine pack size.'),
(3,'SS Bin Storage Racks','ss-bin-storage','🧪','Stainless steel bin rack systems for pharmacy dispensing, easy retrieval and hygiene.','SS 304 grade bins|Colour-coded options|Anti-tilt bin design|Easy-clean modular system|Wall or freestanding','assets/images/products/pharma-bin-racks.jpg','SS 304 Grade','Mirror Polish','Up to 150 kg/shelf','5 Years',0,7,'SS Bin Storage Racks keep dispensing areas organised, hygienic, and efficient.'),
(4,'Wine Display Shelving','wine-display-shelving','🍷','Elegant retail display shelving for wine shops, showcase every bottle beautifully.','Horizontal bottle cradle|50 to 5000 bottle capacity|Custom wood or steel finish|Temperature-zone labels|Modular expandable','assets/images/products/retail-display-racks.jpg','Mild Steel / Timber','Epoxy / Natural Wood','50-5000 bottles','3 Years',1,8,'Wine Display Racks combine functionality with aesthetic appeal for any wine shop.'),
(5,'Pallet Storage Racks','pallet-storage-racks','🏗️','Heavy-duty pallet racking for maximum load capacity, the backbone of any warehouse.','Up to 5000 kg per level|Heights up to 12 metres|Bolt-free modular assembly|Forklift compatible|Galvanised option','assets/images/products/glass-shelf-racks.jpg','IS 2062 Steel','Powder Coat / Galvanized','Up to 5000 kg/level','5 Years',1,9,'Engineered for the most demanding warehouse environments with unmatched strength.'),
(5,'Cantilever Racks','cantilever-racks','🔧','Open-arm racking for long goods, pipes, timber, steel bars, rolls.','Arms up to 2m long|No front columns|Forklift accessible|Single and double-sided|Adjustable arm heights','assets/images/products/cantilever-roll-rack.jpg','High-Tensile Steel','Powder Coat / Galvanized','Up to 2000 kg/arm','5 Years',0,10,'Cantilever Racks eliminate front columns to give unobstructed forklift access to long loads.'),
(5,'Mezzanine Floor Systems','mezzanine-floors','🏢','Structural steel platforms that double your usable floor space without building extensions.','Custom span and load design|Anti-skid GI deck|Integrated staircase|IS structural standards|Fast installation','assets/images/products/supermarket-full-setup.jpg','Structural Steel','Painted and Anti-Skid','Up to 1000 kg/sqm','10 Years',0,11,'Mezzanine Floor Systems are the most cost-effective answer when floor space runs out.'),
(6,'Library and Book Racks','library-book-racks','📚','Safe, durable shelving for libraries and classrooms, books, files, and study material.','Anti-tip wall anchors|Rounded safe edges|Open and closed shelves|Multiple colours|Quick assembly','assets/images/products/school-glass-racks.jpg','MS Steel','Powder Coat','Up to 200 kg/shelf','3 Years',1,12,'Built with student safety at the forefront with anti-tip wall anchors and rounded edges throughout.'),
(6,'Stationery Display Racks','stationery-display','📖','Multi-tier glass shelf display racks for stationery stores and school supply shops.','Multi-tier glass shelves|Dark powder-coat frame|Wide slot spacing|Suitable for charts and files|Easy to clean','assets/images/products/school-stationery-racks.jpg','MS Steel and Glass','Powder Coat','Up to 150 kg/shelf','3 Years',0,13,'Multi-tier glass shelf display racks keep stationery organised and beautifully visible.'),
(6,'Slotted Angle Racks','slotted-angle-racks','🔩','Versatile light-to-medium duty shelving, fast to assemble, easy to reconfigure.','Multiple size options|Powder-coat finish|Adjustable heights|Quick no-tool assembly|Light to medium duty','assets/images/products/slotted-angle-racks.jpg','MS / GI Steel','Powder Coat','100-500 kg/shelf','3 Years',0,14,'Most flexible rack system, ideal for institutions, labs, storerooms, and archives.');

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL,
  `icon` VARCHAR(10) NOT NULL DEFAULT '⚙️',
  `description` TEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `services` (`title`,`icon`,`description`,`sort_order`) VALUES
  ('Free Site Survey','📐','Our engineers visit your premises, measure the space, and design the ideal rack layout completely free, no obligation.',1),
  ('Custom Manufacturing','🏭','Every rack is fabricated in-house to your exact specs using IS-certified steel. No off-the-shelf compromises.',2),
  ('Professional Installation','🔧','Trained installation teams deploy across 50+ cities in India, completing projects on time and to specification.',3),
  ('Design and Planning','✏️','Full rack layout design service using CAD to optimise every square metre of your floor space.',4),
  ('After-Sales Support','💬','Spare parts, shelf modifications, and installation guidance available long after your project is delivered.',5),
  ('Pan-India Delivery','🚚','We deliver and install storage solutions across all major cities and states in India.',6);

CREATE TABLE IF NOT EXISTS `client_logos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `image_path` VARCHAR(300) NOT NULL DEFAULT '',
  `website_url` VARCHAR(300) NOT NULL DEFAULT '#',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `client_logos` (`name`,`website_url`,`sort_order`) VALUES
  ('FreshMart Supermarkets','#',1),('HealthFirst Pharmacy','#',2),
  ('Mega Warehousing','#',3),('Apollo Distribution','#',4),
  ('GreenBasket Organics','#',5),('Vintage Vines','#',6),
  ('City Pharma Network','#',7),('Govt College of Engineering','#',8);

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `company` VARCHAR(150) NOT NULL DEFAULT '',
  `role` VARCHAR(100) NOT NULL DEFAULT '',
  `industry` VARCHAR(80) NOT NULL DEFAULT '',
  `stars` TINYINT NOT NULL DEFAULT 5,
  `review` TEXT NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `testimonials` (`name`,`company`,`role`,`industry`,`stars`,`review`,`is_featured`,`sort_order`) VALUES
  ('Rajesh Kumar','Mega Warehousing Pvt. Ltd.','Operations Director','Warehouse',5,'Ezee Racks completely transformed our warehouse. Sturdy racks, on-time delivery, professional installation.',1,1),
  ('Dr. Priya Menon','HealthFirst Pharmacy Chain','Procurement Head','Pharmacy',5,'Perfectly compliant, rustproof, and very easy to maintain. Outstanding quality at a fair price.',1,2),
  ('Anand Sharma','FreshMart Supermarkets','Store Development Head','Supermarket',5,'Our stores look completely professional. Product visibility improved and sales went up noticeably.',1,3),
  ('Prof. Sita Ram','Govt. College of Engineering','Librarian','Institution',5,'Exactly what our library needed, safe for students, easy to expand. Excellent after-sales support.',1,4);

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `company` VARCHAR(150) NOT NULL DEFAULT '',
  `product` VARCHAR(150) NOT NULL DEFAULT '',
  `industry` VARCHAR(100) NOT NULL DEFAULT '',
  `message` TEXT NOT NULL,
  `source` ENUM('contact','quote','other') NOT NULL DEFAULT 'contact',
  `status` ENUM('new','read','replied','closed') NOT NULL DEFAULT 'new',
  `ip_address` VARCHAR(45) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT '',
  `icon` VARCHAR(10) NOT NULL DEFAULT '🏗️',
  `image_path` VARCHAR(300) NOT NULL DEFAULT '',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `gallery` (`title`,`category`,`icon`,`image_path`,`sort_order`) VALUES
  ('SS Tray Fruit and Vegetable Racks','Supermarket','🥦','assets/images/gallery/01-ss-veg-racks.jpg',1),
  ('Glass Shelf Display Racks','Supermarket','🛒','assets/images/gallery/02-glass-shelf-racks.jpg',2),
  ('Full Supermarket Rack Setup','Supermarket','🏪','assets/images/gallery/03-supermarket-setup.jpg',3),
  ('Pharmacy Wall Shelving','Pharmacy','💊','assets/images/gallery/04-pharmacy-racks.jpg',4),
  ('Retail Display Rack System','Retail','🏪','assets/images/gallery/05-retail-display.jpg',5),
  ('School Stationery Racks','Institution','📚','assets/images/gallery/06-school-racks.jpg',6),
  ('Supermarket Gondola Racks','Supermarket','🛒','assets/images/gallery/07-supermarket-gondola.jpg',7),
  ('Glass Shelf Stationery Display','Institution','📖','assets/images/gallery/08-stationery-racks.jpg',8),
  ('Slotted Angle Storage Racks','Warehouse','🔩','assets/images/gallery/09-slotted-angle.jpg',9),
  ('Slatwall Bag Display System','Retail','👜','assets/images/gallery/10-slatwall-display.jpg',10),
  ('Heavy Duty Orange Rack System','Hypermart','🏪','assets/images/gallery/11-orange-racks.jpg',11),
  ('Bin Storage Rack System','Pharmacy','💊','assets/images/gallery/12-bin-racks.jpg',12);

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(150) NOT NULL DEFAULT '',
  `last_login` TIMESTAMP NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ADMIN_USER_PLACEHOLDER

CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(300) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `faq` (`question`,`answer`,`sort_order`) VALUES
  ('Do you provide installation services?','Yes. Ezee Racks provides end-to-end service including free site survey, custom design, manufacturing, delivery, and professional installation across 50+ cities.',1),
  ('What is your minimum order quantity?','No strict minimum. We supply single units for small shops as well as large warehouse projects.',2),
  ('How long does manufacturing and delivery take?','Standard products: 7 to 14 business days. Custom or large projects: 3 to 6 weeks.',3),
  ('Do you offer a warranty?','Yes. 5 years on warehouse racks, 3 years on standard shelving, and up to 10 years on mezzanine floors.',4),
  ('Can I get custom sizes and finishes?','Absolutely. We fabricate to any dimensions and offer powder-coat in all RAL colours, galvanising, stainless steel, and wood finishes.',5),
  ('Do you deliver outside Karnataka?','Yes. We deliver and install across India in 50+ cities.',6);

EZSQL;


// Generate a real bcrypt hash for the default password
$defaultPassword = 'ezeeracks2025';
$adminHash = password_hash($defaultPassword, PASSWORD_DEFAULT);
$sql = str_replace('ADMIN_USER_PLACEHOLDER',
    "INSERT IGNORE INTO `admin_users` (`username`,`password_hash`,`email`) VALUES ('admin','$adminHash','admin@ezeeracks.com');",
    $sql);

// Split and execute each statement
// Remove comment lines first
$sqlClean = preg_replace('/^--.*$/m', '', $sql);
$statements = array_filter(array_map('trim', explode(';', $sqlClean)));
$tableCount = 0;
foreach ($statements as $stmt) {
    if (empty($stmt) || strlen(trim($stmt)) < 3) continue;
    try {
        $pdo->exec($stmt);
        if (stripos($stmt, 'CREATE TABLE') !== false) {
            preg_match('/CREATE TABLE IF NOT EXISTS `([^`]+)`/', $stmt, $m);
            step('ok', 'Table ready: ' . ($m[1] ?? ''));
            $tableCount++;
        } elseif (stripos($stmt, 'ALTER TABLE') !== false) {
            preg_match('/ALTER TABLE `([^`]+)`/', $stmt, $m);
            step('ok', 'Table upgraded: ' . ($m[1] ?? ''));
        }
    } catch (PDOException $e) {
        // Ignore "column already exists" and "duplicate key" errors
        $code = $e->getCode();
        $msg  = $e->getMessage();
        if (str_contains($msg, 'Duplicate column') || str_contains($msg, 'already exists') || $code == '42S21') {
            // Column already there - fine
        } elseif (str_contains($msg, 'Duplicate entry') || $code == 23000) {
            // Duplicate INSERT - fine, using INSERT IGNORE
        } else {
            step('warn', 'Notice: ' . substr($msg, 0, 100));
        }
    }
}

// 4. Update includes/db.php with new credentials
$dbPhpPath = __DIR__ . '/includes/db.php';
if (file_exists($dbPhpPath)) {
    $content = file_get_contents($dbPhpPath);
    $content = preg_replace("/define\('DB_HOST',\s*'[^']*'\)/", "define('DB_HOST', '$host')", $content);
    $content = preg_replace("/define\('DB_NAME',\s*'[^']*'\)/", "define('DB_NAME', '$name')", $content);
    $content = preg_replace("/define\('DB_USER',\s*'[^']*'\)/", "define('DB_USER', '$user')", $content);
    $content = preg_replace("/define\('DB_PASS',\s*'[^']*'\)/", "define('DB_PASS', '$pass')", $content);
    $content = preg_replace("/define\('DB_PORT',\s*'[^']*'\)/", "define('DB_PORT', '$port')", $content);
    file_put_contents($dbPhpPath, $content);
    step('ok', 'Updated includes/db.php with your credentials');
} else {
    step('warn', 'Could not find includes/db.php — update it manually');
}

// 5. Create lock file
if ($ok) {
    file_put_contents($lockFile, date('Y-m-d H:i:s') . ' — Installed successfully');
    step('ok', 'Installer locked', 'install.lock created — delete it to re-run the installer');
}

echo '<hr>';
if ($ok): ?>
  <div class="step step-ok" style="font-size:1rem;padding:1.2rem">
    <span class="step-ico" style="font-size:1.6rem">🎉</span>
    <div>
      <strong>Installation Complete!</strong>
      <?= $tableCount ?> tables created and seeded with default data.
      Your Ezee Racks website is ready to use.
    </div>
  </div>
  <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:1rem">
    <a href="index.php" class="btn btn-green">🌐 Go to Website →</a>
    <a href="admin/index.php" class="btn btn-red">🔐 Go to Admin Panel →</a>
  </div>
  <p style="font-size:.78rem;color:#9ca3af;margin-top:1rem">
    Admin login: <strong>admin</strong> / <strong>ezeeracks2025</strong> &nbsp;|&nbsp;
    <strong>Please delete install.php</strong> from your server after confirming the site works.
  </p>
<?php else: ?>
  <div class="step step-err">
    <span class="step-ico">❌</span>
    <div><strong>Installation had errors</strong> — check the steps above and try again.</div>
  </div>
<?php endif; ?>

  </div>
</div>
</body>
</html>
