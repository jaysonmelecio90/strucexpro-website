-- ============================================================
--  PharmaPOS — Complete Database Schema
--  Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(120) NOT NULL,
  `username`   VARCHAR(60)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `password_changed_at` DATETIME DEFAULT NULL,
  `role`       ENUM('admin','pharmacist','cashier') DEFAULT 'cashier',
  `email`      VARCHAR(120),
  `phone`      VARCHAR(30),
  `status`     ENUM('active','inactive') DEFAULT 'active',
  `last_login` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `categories` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(100) NOT NULL,
  `description` TEXT,
  `color`       VARCHAR(20) DEFAULT '#0d9488',
  `status`      ENUM('active','inactive') DEFAULT 'active',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `suppliers` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code`        VARCHAR(30) UNIQUE,
  `name`        VARCHAR(150) NOT NULL,
  `contact`     VARCHAR(100),
  `phone`       VARCHAR(30),
  `email`       VARCHAR(120),
  `address`     TEXT,
  `tin`         VARCHAR(60),
  `terms`       VARCHAR(100),
  `status`      ENUM('active','inactive') DEFAULT 'active',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `products` (
  `id`                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `sku`                   VARCHAR(60) UNIQUE,
  `barcode`               VARCHAR(100) UNIQUE,
  `category_id`           INT UNSIGNED,
  `supplier_id`           INT UNSIGNED,
  `name`                  VARCHAR(200) NOT NULL,
  `generic_name`          VARCHAR(200),
  `brand`                 VARCHAR(120),
  `dosage_form`           ENUM('tablet','capsule','syrup','suspension','injection','ointment','cream','drops','suppository','patch','powder','lotion','gel','inhaler','other') DEFAULT 'tablet',
  `strength`              VARCHAR(80),
  `unit`                  VARCHAR(40) DEFAULT 'pc',
  `description`           TEXT,
  `selling_price`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `cost_price`            DECIMAL(12,2) DEFAULT 0.00,
  `quantity`              INT DEFAULT 0,
  `min_quantity`          INT DEFAULT 10,
  `max_quantity`          INT DEFAULT 500,
  `location`              VARCHAR(80),
  `requires_rx`           TINYINT(1) DEFAULT 0,
  `is_controlled`         TINYINT(1) DEFAULT 0,
  `status`                ENUM('active','inactive','discontinued') DEFAULT 'active',
  `image`                 VARCHAR(255),
  `created_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `product_batches` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id`  INT UNSIGNED NOT NULL,
  `batch_no`    VARCHAR(100),
  `quantity`    INT DEFAULT 0,
  `cost`        DECIMAL(12,2) DEFAULT 0.00,
  `mfg_date`    DATE,
  `expiry_date` DATE,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `customers` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code`       VARCHAR(30) UNIQUE,
  `name`       VARCHAR(150) NOT NULL,
  `phone`      VARCHAR(30),
  `email`      VARCHAR(120),
  `address`    TEXT,
  `dob`        DATE,
  `gender`     ENUM('male','female','other'),
  `notes`      TEXT,
  `points`     INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `prescriptions` (
  `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `rx_number`         VARCHAR(60) UNIQUE NOT NULL,
  `customer_id`       INT UNSIGNED,
  `doctor_name`       VARCHAR(150),
  `doctor_prc`        VARCHAR(60),
  `doctor_clinic`     VARCHAR(200),
  `prescription_date` DATE,
  `valid_until`       DATE,
  `diagnosis`         TEXT,
  `notes`             TEXT,
  `status`            ENUM('pending','partial','dispensed','expired','cancelled') DEFAULT 'pending',
  `created_at`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `prescription_items` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `prescription_id` INT UNSIGNED NOT NULL,
  `product_id`      INT UNSIGNED,
  `medicine_name`   VARCHAR(200) NOT NULL,
  `quantity`        INT DEFAULT 1,
  `dosage`          VARCHAR(100),
  `frequency`       VARCHAR(100),
  `duration`        VARCHAR(80),
  `instructions`    TEXT,
  `dispensed_qty`   INT DEFAULT 0,
  FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sales` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `invoice_no`      VARCHAR(60) UNIQUE NOT NULL,
  `sale_date`       DATE NOT NULL,
  `customer_id`     INT UNSIGNED,
  `prescription_id` INT UNSIGNED,
  `user_id`         INT UNSIGNED NOT NULL,
  `subtotal`        DECIMAL(12,2) DEFAULT 0.00,
  `discount_type`   ENUM('fixed','percent') DEFAULT 'fixed',
  `discount_value`  DECIMAL(12,2) DEFAULT 0.00,
  `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
  `tax_rate`        DECIMAL(5,2) DEFAULT 0.00,
  `tax_amount`      DECIMAL(12,2) DEFAULT 0.00,
  `total`           DECIMAL(12,2) DEFAULT 0.00,
  `paid_amount`     DECIMAL(12,2) DEFAULT 0.00,
  `change_amount`   DECIMAL(12,2) DEFAULT 0.00,
  `payment_method`  ENUM('cash','gcash','maya','card','credit','philhealth') DEFAULT 'cash',
  `reference_no`    VARCHAR(80),
  `notes`           TEXT,
  `status`          ENUM('completed','void','refunded') DEFAULT 'completed',
  `void_reason`     TEXT,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`)     REFERENCES `customers`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`)         REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sale_items` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `sale_id`      INT UNSIGNED NOT NULL,
  `product_id`   INT UNSIGNED,
  `product_name` VARCHAR(200) NOT NULL,
  `batch_id`     INT UNSIGNED,
  `quantity`     INT NOT NULL,
  `unit_price`   DECIMAL(12,2) NOT NULL,
  `discount`     DECIMAL(12,2) DEFAULT 0.00,
  `subtotal`     DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (`sale_id`)    REFERENCES `sales`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `purchases` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `po_number`     VARCHAR(60) UNIQUE NOT NULL,
  `supplier_id`   INT UNSIGNED,
  `user_id`       INT UNSIGNED NOT NULL,
  `order_date`    DATE,
  `expected_date` DATE,
  `received_date` DATE,
  `subtotal`      DECIMAL(12,2) DEFAULT 0.00,
  `tax_amount`    DECIMAL(12,2) DEFAULT 0.00,
  `total`         DECIMAL(12,2) DEFAULT 0.00,
  `paid_amount`   DECIMAL(12,2) DEFAULT 0.00,
  `status`        ENUM('draft','ordered','partial','received','cancelled') DEFAULT 'draft',
  `notes`         TEXT,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`)     REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `purchase_items` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `purchase_id`  INT UNSIGNED NOT NULL,
  `product_id`   INT UNSIGNED,
  `product_name` VARCHAR(200) NOT NULL,
  `batch_no`     VARCHAR(100),
  `expiry_date`  DATE,
  `quantity`     INT NOT NULL,
  `received_qty` INT DEFAULT 0,
  `cost`         DECIMAL(12,2) NOT NULL,
  `subtotal`     DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (`purchase_id`) REFERENCES `purchases`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)  REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_logs` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id`      INT UNSIGNED NOT NULL,
  `user_id`         INT UNSIGNED NOT NULL,
  `type`            ENUM('sale','purchase','add','deduct','correction','expired','damaged','returned','transfer') NOT NULL,
  `reference`       VARCHAR(80),
  `qty_before`      INT NOT NULL,
  `qty_change`      INT NOT NULL,
  `qty_after`       INT NOT NULL,
  `note`            TEXT,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `settings` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `skey`       VARCHAR(100) UNIQUE NOT NULL,
  `svalue`     TEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `activity_log` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED,
  `action`     VARCHAR(200),
  `details`    TEXT,
  `ip`         VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- ─── Seed Data ──────────────────────────────────────────────

-- password = admin123
INSERT INTO `users` (`name`,`username`,`password`,`role`) VALUES
('System Admin','admin','$2y$10$ItwkUXTq71U9mKSXYafJEenPeLlPD/TVbqWd8kThuaQ5deHomqEUC','admin'),
('Pharmacist One','pharma','$2y$10$ItwkUXTq71U9mKSXYafJEenPeLlPD/TVbqWd8kThuaQ5deHomqEUC','pharmacist'),
('Cashier One','cashier','$2y$10$ItwkUXTq71U9mKSXYafJEenPeLlPD/TVbqWd8kThuaQ5deHomqEUC','cashier');

INSERT INTO `categories` (`name`,`color`) VALUES
('Antibiotics','#ef4444'),
('Pain Relievers','#f97316'),
('Vitamins & Supplements','#22c55e'),
('Antihypertensive','#3b82f6'),
('Antidiabetic','#8b5cf6'),
('Antihistamine','#06b6d4'),
('Cough & Cold','#64748b'),
('Antacid & GI','#84cc16'),
('Topical & Derma','#ec4899'),
('Medical Supplies','#0d9488'),
('Personal Care','#f59e0b'),
('Herbal & Alternative','#10b981');

INSERT INTO `suppliers` (`code`,`name`,`contact`,`phone`,`email`) VALUES
('SUP-001','Unilab Inc.','Sales Team','+63 2 8888 8888','orders@unilab.com.ph'),
('SUP-002','Pfizer Philippines','Account Manager','+63 2 7777 7777','ph.orders@pfizer.com'),
('SUP-003','Generic Pharma Corp','Mr. Santos','+63 917 123 4567','sales@genericpharma.ph');

-- Sample products so the POS has something to display
INSERT INTO `products` (`sku`,`category_id`,`supplier_id`,`name`,`generic_name`,`brand`,`dosage_form`,`strength`,`unit`,`selling_price`,`cost_price`,`quantity`,`min_quantity`,`requires_rx`) VALUES
('SKU-001',1,1,'Amoxicillin 500mg','Amoxicillin','Amoxil','capsule','500mg','cap',8.50,5.00,200,30,1),
('SKU-002',2,1,'Paracetamol 500mg','Paracetamol','Biogesic','tablet','500mg','tab',2.50,1.20,500,50,0),
('SKU-003',2,2,'Ibuprofen 400mg','Ibuprofen','Advil','tablet','400mg','tab',6.00,3.50,150,20,0),
('SKU-004',3,1,'Vitamin C 500mg','Ascorbic Acid','Cee','tablet','500mg','tab',3.00,1.50,400,40,0),
('SKU-005',4,2,'Losartan 50mg','Losartan','Cozaar','tablet','50mg','tab',12.00,7.50,80,15,1),
('SKU-006',5,1,'Metformin 500mg','Metformin','Glucophage','tablet','500mg','tab',5.50,3.00,120,20,1),
('SKU-007',6,3,'Cetirizine 10mg','Cetirizine','Virlix','tablet','10mg','tab',7.00,4.00,90,15,0),
('SKU-008',7,3,'Salbutamol Syrup','Salbutamol','Ventolin','syrup','2mg/5ml','btl',85.00,55.00,30,10,1),
('SKU-009',8,1,'Omeprazole 20mg','Omeprazole','Losec','capsule','20mg','cap',9.50,6.00,75,15,1),
('SKU-010',10,3,'Face Mask (Surgical)','','3-Ply','other','','box',120.00,80.00,50,10,0);

INSERT INTO `customers` (`name`,`phone`,`email`,`gender`) VALUES
('Juan Dela Cruz','+63 917 555 1234','juan@example.com','male'),
('Maria Santos','+63 917 555 5678','maria@example.com','female'),
('Pedro Garcia','+63 917 555 9012',NULL,'male');

INSERT INTO `settings` (`skey`,`svalue`) VALUES
('pharmacy_name','PharmaCare Plus'),
('tagline','Your Trusted Community Pharmacy'),
('address','123 Health Avenue, Wellness City, Philippines'),
('phone','+63 912 345 6789'),
('email','info@pharmacare.ph'),
('tin','000-000-000-000'),
('currency_symbol','PHP '),
('currency_code','PHP'),
('tax_enabled','0'),
('tax_rate','12'),
('receipt_header','Thank you for choosing us!'),
('receipt_footer','Get well soon! Come back for refills.'),
('low_stock_days','10'),
('expiry_alert_days','30'),
('invoice_prefix','INV'),
('po_prefix','PO'),
('rx_prefix','RX'),
('allow_negative_stock','0'),
('loyalty_enabled','0'),
('points_per_peso','1');
