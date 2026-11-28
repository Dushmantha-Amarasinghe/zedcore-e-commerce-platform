USE `zedcore`;

INSERT INTO `gender` (`gender_id`, `gender_name`) VALUES (1, 'Male'), (2, 'Female');

INSERT INTO `status` (`status_id`, `status`) VALUES (1, 'Active'), (2, 'Blocked');

INSERT INTO `month` (`month_id`, `month_name`) VALUES
(1, 'January'), (2, 'February'), (3, 'March'), (4, 'April'), (5, 'May'), (6, 'June'),
(7, 'July'), (8, 'August'), (9, 'September'), (10, 'October'), (11, 'November'), (12, 'December');

INSERT INTO `admin_categories` (`id`, `ad_cat_name`) VALUES
(1, 'Dashboard'), (2, 'Products'), (3, 'History'), (5, 'Users'),
(6, 'Shops'), (7, 'Admins'), (8, 'Orders'), (9, 'Home');

INSERT INTO `condition` (`condition_id`, `condition_name`) VALUES (1, 'Brand New'), (2, 'Used');

INSERT INTO `seller_product_add_permission` (`id`, `type`, `status`) VALUES (1, 'Model', 2), (2, 'Category', 2), (3, 'Brand', 2), (4, 'Color', 2);

INSERT INTO `province` (`province_id`, `province_name`) VALUES
(1, 'Western'),
(2, 'Central'),
(3, 'Southern'),
(4, 'Northern'),
(5, 'Eastern'),
(6, 'North Western'),
(7, 'North Central'),
(8, 'Uva'),
(9, 'Sabaragamuwa');

INSERT INTO `district` (`district_id`, `district_name`, `province_province_id`) VALUES
(1, 'Colombo', 1),
(2, 'Gampaha', 1),
(3, 'Kalutara', 1),
(4, 'Kandy', 2),
(5, 'Matale', 2),
(6, 'Nuwara Eliya', 2),
(7, 'Galle', 3),
(8, 'Matara', 3),
(9, 'Hambantota', 3),
(10, 'Jaffna', 4),
(11, 'Kilinochchi', 4),
(12, 'Mannar', 4),
(13, 'Vavuniya', 4),
(14, 'Mullaitivu', 4),
(15, 'Batticaloa', 5),
(16, 'Ampara', 5),
(17, 'Trincomalee', 5),
(18, 'Kurunegala', 6),
(19, 'Puttalam', 6),
(20, 'Anuradhapura', 7),
(21, 'Polonnaruwa', 7),
(22, 'Badulla', 8),
(23, 'Monaragala', 8),
(24, 'Ratnapura', 9),
(25, 'Kegalle', 9);

INSERT INTO `city` (`city_id`, `city_name`, `district_district_id`) VALUES
(1, 'Colombo', 1),
(2, 'Dehiwala-Mount Lavinia', 1),
(3, 'Moratuwa', 1),
(4, 'Gampaha', 2),
(5, 'Negombo', 2),
(6, 'Kalutara', 3),
(7, 'Panadura', 3),
(8, 'Kandy', 4),
(9, 'Peradeniya', 4),
(10, 'Matale', 5),
(11, 'Nuwara Eliya', 6),
(12, 'Galle', 7),
(13, 'Hikkaduwa', 7),
(14, 'Matara', 8),
(15, 'Hambantota', 9),
(16, 'Jaffna', 10),
(17, 'Kilinochchi', 11),
(18, 'Mannar', 12),
(19, 'Vavuniya', 13),
(20, 'Mullaitivu', 14),
(21, 'Batticaloa', 15),
(22, 'Ampara', 16),
(23, 'Trincomalee', 17),
(24, 'Kurunegala', 18),
(25, 'Puttalam', 19),
(26, 'Chilaw', 19),
(27, 'Anuradhapura', 20),
(28, 'Polonnaruwa', 21),
(29, 'Badulla', 22),
(30, 'Monaragala', 23),
(31, 'Ratnapura', 24),
(32, 'Kegalle', 25);

INSERT INTO `delivery_fees` (`district_id_del`, `fee`) VALUES
(1, 350),
(2, 350),
(3, 350),
(4, 450),
(5, 450),
(6, 450),
(7, 450),
(8, 450),
(9, 450),
(10, 450),
(11, 450),
(12, 450),
(13, 450),
(14, 450),
(15, 450),
(16, 450),
(17, 450),
(18, 450),
(19, 450),
(20, 450),
(21, 450),
(22, 450),
(23, 450),
(24, 450),
(25, 450);

