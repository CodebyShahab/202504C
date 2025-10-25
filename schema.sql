CREATE TABLE `packages` (
  `package_id` INT(11) NOT NULL AUTO_INCREMENT,
  `package_name` VARCHAR(255) NOT NULL,
  `package_type` VARCHAR(50) NOT NULL,
  `duration_days` INT(11) NOT NULL,
  `base_cost` DECIMAL(10,2) NOT NULL,
  `selling_price` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Draft',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`package_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;