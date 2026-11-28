CREATE DATABASE IF NOT EXISTS `zedcore` DEFAULT CHARACTER SET utf8mb4;
USE `zedcore`;

CREATE TABLE `admin` (
  `admin_id` INT NOT NULL AUTO_INCREMENT,
  `admin_email` VARCHAR(100) NOT NULL,
  `fname` VARCHAR(45) NOT NULL,
  `lname` VARCHAR(45) NOT NULL,
  `role` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `added_date` DATETIME NOT NULL,
  `gender_gender_id` INT NOT NULL,
  `img` VARCHAR(100) DEFAULT NULL,
  `status` INT NOT NULL,
  `req_password` INT NOT NULL,
  PRIMARY KEY (`admin_email`),
  KEY `FK_admin_gender` (`gender_gender_id`),
  KEY `FK_admin_status` (`status`),
  KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `admin_cat` (
  `admin_email` VARCHAR(100) NOT NULL,
  `cat_id` INT NOT NULL,
  KEY `FK_admin_cat_admin_categories` (`cat_id`),
  KEY `FK_admin_cat_admin` (`admin_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `admin_categories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `ad_cat_name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `alerts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `msg_header` VARCHAR(50) NOT NULL,
  `d-status` INT NOT NULL,
  `alert_msg` VARCHAR(100) NOT NULL,
  `user_id` VARCHAR(100) NOT NULL,
  `read_status` INT NOT NULL,
  `pid` INT DEFAULT NULL,
  `shop_id` VARCHAR(50) DEFAULT NULL,
  `p_img` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_alerts_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `brand` (
  `brand_id` INT NOT NULL AUTO_INCREMENT,
  `brand_name` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `cart` (
  `cart_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` VARCHAR(100) NOT NULL,
  `product_id` INT NOT NULL,
  `user_qty` INT NOT NULL,
  `tik` INT NOT NULL,
  PRIMARY KEY (`cart_id`),
  KEY `FK__user` (`user_id`),
  KEY `FK__products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `category` (
  `cat_id` INT NOT NULL AUTO_INCREMENT,
  `cat_name` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `category_has_brand` (
  `category_cat_id` INT NOT NULL,
  `brand_brand_id` INT NOT NULL,
  KEY `FK__category` (`category_cat_id`),
  KEY `FK__brand` (`brand_brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `city` (
  `city_id` INT NOT NULL AUTO_INCREMENT,
  `city_name` VARCHAR(45) DEFAULT NULL,
  `district_district_id` INT DEFAULT NULL,
  PRIMARY KEY (`city_id`),
  KEY `FK_city_district` (`district_district_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `color` (
  `clr_id` INT NOT NULL AUTO_INCREMENT,
  `clr_name` VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (`clr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `condition` (
  `condition_id` INT NOT NULL AUTO_INCREMENT,
  `condition_name` VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (`condition_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `delivery_fees` (
  `district_id_del` INT NOT NULL,
  `free` DOUBLE NOT NULL,
  KEY `FK_delivery_fees_district` (`district_id_del`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `district` (
  `district_id` INT NOT NULL AUTO_INCREMENT,
  `district_name` VARCHAR(45) DEFAULT NULL,
  `province_province_id` INT NOT NULL,
  PRIMARY KEY (`district_id`),
  KEY `FK__province` (`province_province_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `followed_shop` (
  `user_id` VARCHAR(100) NOT NULL,
  `shop_id` INT NOT NULL,
  KEY `FK_followed_shop_user` (`user_id`),
  KEY `FK_followed_shop_shop` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `gender` (
  `gender_id` INT NOT NULL,
  `gender_name` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`gender_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `home_content_manage` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `category_id` INT NOT NULL,
  `img1` VARCHAR(100) DEFAULT NULL,
  `img2` VARCHAR(100) DEFAULT NULL,
  `img3` VARCHAR(100) DEFAULT NULL,
  `status` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_home_content_manage_category` (`category_id`),
  KEY `FK_home_content_manage_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `invoice` (
  `invoice_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` VARCHAR(20) NOT NULL,
  `date` DATETIME NOT NULL,
  `total` DOUBLE NOT NULL,
  `in_qty` INT NOT NULL,
  `status` INT NOT NULL,
  `p_invoice_id` INT NOT NULL,
  `in_user_email` VARCHAR(100) NOT NULL,
  `delivery_price` DOUBLE NOT NULL,
  PRIMARY KEY (`invoice_id`),
  KEY `FK_invoice_product` (`p_invoice_id`),
  KEY `FK_invoice_user` (`in_user_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `invoice_address` (
  `in_id` INT NOT NULL AUTO_INCREMENT,
  `o_id` VARCHAR(50) NOT NULL,
  `city_city_id` INT NOT NULL,
  `line1` TEXT NOT NULL,
  `postal_code` VARCHAR(10) NOT NULL,
  `user_id` INT NOT NULL,
  PRIMARY KEY (`in_id`),
  KEY `FK_invoice_address_user` (`user_id`),
  KEY `FK_invoice_address_city` (`city_city_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `model` (
  `model_id` INT NOT NULL AUTO_INCREMENT,
  `model_name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `model_has_brand` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `model_model_id` INT NOT NULL,
  `brand_brand_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK__model` (`model_model_id`),
  KEY `FK_model_has_brand_brand` (`brand_brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `month` (
  `month_id` INT NOT NULL,
  `month_name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`month_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `msgadmin` (
  `msg_id` INT NOT NULL AUTO_INCREMENT,
  `sender` VARCHAR(100) NOT NULL,
  `receiver` VARCHAR(100) NOT NULL,
  `date` DATETIME NOT NULL,
  `read_status` INT NOT NULL,
  `content` TEXT NOT NULL,
  PRIMARY KEY (`msg_id`),
  KEY `FK_msgadmin_user` (`sender`),
  KEY `FK_msgadmin_user_2` (`receiver`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `product` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `price` DOUBLE NOT NULL DEFAULT '0',
  `qty` INT NOT NULL,
  `description` TEXT NOT NULL,
  `spec` TEXT NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `datetime_added` DATETIME NOT NULL,
  `view` INT NOT NULL,
  `category_cat_id` INT NOT NULL,
  `model_has_brand_id` INT NOT NULL,
  `condition_condition_id` INT NOT NULL,
  `status_status_id` INT NOT NULL,
  `admin_status` INT NOT NULL DEFAULT '1',
  `user_email` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_product_category_has_brand` (`category_cat_id`),
  KEY `FK_product_status` (`status_status_id`),
  KEY `FK_product_user` (`user_email`),
  KEY `FK_product_model_has_brand` (`model_has_brand_id`),
  KEY `FK_product_condition` (`condition_condition_id`),
  KEY `FK_product_status_2` (`admin_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `product_has_color` (
  `product_id` INT NOT NULL,
  `color_clr_id` INT NOT NULL,
  KEY `FK__product22` (`product_id`),
  KEY `FK__color` (`color_clr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `product_img` (
  `img_path` VARCHAR(100) NOT NULL,
  `product_id` INT NOT NULL,
  PRIMARY KEY (`img_path`),
  KEY `FK__product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `province` (
  `province_id` INT NOT NULL AUTO_INCREMENT,
  `province_name` VARCHAR(45) DEFAULT NULL,
  PRIMARY KEY (`province_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `purchase_history` (
  `h_id` INT NOT NULL AUTO_INCREMENT,
  `p_id` INT NOT NULL,
  `or_id` VARCHAR(50) NOT NULL,
  `u_id` INT NOT NULL,
  `qty` INT NOT NULL,
  `status` INT NOT NULL,
  PRIMARY KEY (`h_id`),
  KEY `FK_purchase_history_product` (`p_id`),
  KEY `FK_purchase_history_user` (`u_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `question` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(200) NOT NULL,
  `answer` VARCHAR(200) DEFAULT NULL,
  `pid` INT NOT NULL,
  `msg_status` INT NOT NULL,
  `ques_user_id` VARCHAR(100) NOT NULL,
  `time` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_question_product` (`pid`),
  KEY `FK_question_user` (`ques_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `recommend_product` (
  `increment_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  PRIMARY KEY (`increment_id`),
  KEY `FK__user_recommend` (`user_id`),
  KEY `FK__product_recommend` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `review` (
  `review_id` INT NOT NULL AUTO_INCREMENT,
  `review` VARCHAR(150) NOT NULL,
  `stars` INT NOT NULL,
  `product_id` INT NOT NULL,
  `rev_user_id` VARCHAR(100) NOT NULL,
  `alert_id` INT NOT NULL,
  PRIMARY KEY (`review_id`),
  KEY `FK_review_product` (`product_id`),
  KEY `FK_review_user` (`rev_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `seller_product_add_permission` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(50) NOT NULL,
  `status` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_seller_product_add_permission_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `shop` (
  `shop_id` INT NOT NULL AUTO_INCREMENT,
  `seller_id` VARCHAR(100) NOT NULL,
  `shop_name` VARCHAR(100) NOT NULL,
  `shop_pic` VARCHAR(100) DEFAULT NULL,
  `shop_jonied_date` DATETIME NOT NULL,
  `shop_status` INT NOT NULL,
  PRIMARY KEY (`shop_id`),
  KEY `FK_shop_user` (`seller_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `status` (
  `status_id` INT NOT NULL,
  `status` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `user` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `fname` VARCHAR(50) NOT NULL,
  `lname` VARCHAR(45) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `mobile` VARCHAR(10) NOT NULL,
  `bday` INT DEFAULT NULL,
  `bmonth` INT DEFAULT NULL,
  `byear` YEAR DEFAULT NULL,
  `joined_date` DATETIME NOT NULL,
  `verification_code` VARCHAR(20) DEFAULT NULL,
  `img` VARCHAR(100) DEFAULT NULL,
  `gender_gender_id` INT NOT NULL,
  `status_status_id` INT NOT NULL,
  `sell_approve` INT DEFAULT NULL,
  PRIMARY KEY (`email`),
  KEY `fk_user_gender_idx` (`gender_gender_id`),
  KEY `fk_user_status1_idx` (`status_status_id`),
  KEY `FK_user_month` (`bmonth`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `user_has_address` (
  `address_id` INT NOT NULL AUTO_INCREMENT,
  `user_email` VARCHAR(100) NOT NULL,
  `city_city_id` INT NOT NULL,
  `line1` TEXT NOT NULL,
  `postal_code` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`address_id`),
  KEY `FK_user_has_address_user` (`user_email`),
  KEY `FK_user_has_address_city` (`city_city_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `wishlist` (
  `wish_id` INT NOT NULL AUTO_INCREMENT,
  `userwish_id` VARCHAR(100) NOT NULL,
  `wish_p_id` INT NOT NULL,
  PRIMARY KEY (`wish_id`),
  KEY `FK__wish` (`userwish_id`),
  KEY `FK__product_wish` (`wish_p_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


ALTER TABLE `admin` ADD CONSTRAINT `FK_admin_gender` FOREIGN KEY (`gender_gender_id`) REFERENCES `gender` (`gender_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `admin` ADD CONSTRAINT `FK_admin_status` FOREIGN KEY (`status`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `admin_cat` ADD CONSTRAINT `FK_admin_cat_admin` FOREIGN KEY (`admin_email`) REFERENCES `admin` (`admin_email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `admin_cat` ADD CONSTRAINT `FK_admin_cat_admin_categories` FOREIGN KEY (`cat_id`) REFERENCES `admin_categories` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `alerts` ADD CONSTRAINT `FK_alerts_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `cart` ADD CONSTRAINT `FK__products` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `cart` ADD CONSTRAINT `FK__user` FOREIGN KEY (`user_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `category_has_brand` ADD CONSTRAINT `FK__brand` FOREIGN KEY (`brand_brand_id`) REFERENCES `brand` (`brand_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `category_has_brand` ADD CONSTRAINT `FK_category_has_brand_category` FOREIGN KEY (`category_cat_id`) REFERENCES `category` (`cat_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `city` ADD CONSTRAINT `FK_city_district` FOREIGN KEY (`district_district_id`) REFERENCES `district` (`district_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `delivery_fees` ADD CONSTRAINT `FK_delivery_fees_district` FOREIGN KEY (`district_id_del`) REFERENCES `district` (`district_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `district` ADD CONSTRAINT `FK__province` FOREIGN KEY (`province_province_id`) REFERENCES `province` (`province_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `followed_shop` ADD CONSTRAINT `FK_followed_shop_shop` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `followed_shop` ADD CONSTRAINT `FK_followed_shop_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `home_content_manage` ADD CONSTRAINT `FK_home_content_manage_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`cat_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `home_content_manage` ADD CONSTRAINT `FK_home_content_manage_status` FOREIGN KEY (`status`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `invoice` ADD CONSTRAINT `FK_invoice_product` FOREIGN KEY (`p_invoice_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `invoice` ADD CONSTRAINT `FK_invoice_users` FOREIGN KEY (`in_user_email`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `invoice_address` ADD CONSTRAINT `FK_invoice_address_city` FOREIGN KEY (`city_city_id`) REFERENCES `city` (`city_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `invoice_address` ADD CONSTRAINT `FK_invoice_address_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `model_has_brand` ADD CONSTRAINT `FK__model` FOREIGN KEY (`model_model_id`) REFERENCES `model` (`model_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `model_has_brand` ADD CONSTRAINT `FK_model_has_brand_brand` FOREIGN KEY (`brand_brand_id`) REFERENCES `brand` (`brand_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `msgadmin` ADD CONSTRAINT `FK_msgadmin_user` FOREIGN KEY (`sender`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `msgadmin` ADD CONSTRAINT `FK_msgadmin_user_2` FOREIGN KEY (`receiver`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_category_has_brand` FOREIGN KEY (`category_cat_id`) REFERENCES `category_has_brand` (`category_cat_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_condition` FOREIGN KEY (`condition_condition_id`) REFERENCES `condition` (`condition_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_model_has_brand` FOREIGN KEY (`model_has_brand_id`) REFERENCES `model_has_brand` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_status` FOREIGN KEY (`status_status_id`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_status_2` FOREIGN KEY (`admin_status`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product` ADD CONSTRAINT `FK_product_user` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product_has_color` ADD CONSTRAINT `FK__color` FOREIGN KEY (`color_clr_id`) REFERENCES `color` (`clr_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product_has_color` ADD CONSTRAINT `FK__product22` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `product_img` ADD CONSTRAINT `FK__product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `purchase_history` ADD CONSTRAINT `FK_purchase_history_product` FOREIGN KEY (`p_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `purchase_history` ADD CONSTRAINT `FK_purchase_history_user` FOREIGN KEY (`u_id`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `question` ADD CONSTRAINT `FK_question_product` FOREIGN KEY (`pid`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `question` ADD CONSTRAINT `FK_question_user` FOREIGN KEY (`ques_user_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `recommend_product` ADD CONSTRAINT `FK__product_recommend` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `recommend_product` ADD CONSTRAINT `FK__user_recommend` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `review` ADD CONSTRAINT `FK_review_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `review` ADD CONSTRAINT `FK_review_user` FOREIGN KEY (`rev_user_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `seller_product_add_permission` ADD CONSTRAINT `FK_seller_product_add_permission_status` FOREIGN KEY (`status`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `shop` ADD CONSTRAINT `FK_shop_user` FOREIGN KEY (`seller_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `user` ADD CONSTRAINT `fk_user_gender` FOREIGN KEY (`gender_gender_id`) REFERENCES `gender` (`gender_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `user` ADD CONSTRAINT `FK_user_month` FOREIGN KEY (`bmonth`) REFERENCES `month` (`month_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `user` ADD CONSTRAINT `fk_user_status1` FOREIGN KEY (`status_status_id`) REFERENCES `status` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `user_has_address` ADD CONSTRAINT `FK_user_has_address_city` FOREIGN KEY (`city_city_id`) REFERENCES `city` (`city_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `user_has_address` ADD CONSTRAINT `FK_user_has_address_user` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `wishlist` ADD CONSTRAINT `FK__product_wish` FOREIGN KEY (`wish_p_id`) REFERENCES `product` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
ALTER TABLE `wishlist` ADD CONSTRAINT `FK__wish` FOREIGN KEY (`userwish_id`) REFERENCES `user` (`email`) ON DELETE NO ACTION ON UPDATE NO ACTION;
