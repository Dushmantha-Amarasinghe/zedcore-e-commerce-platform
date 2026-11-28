USE `zedcore`;

INSERT INTO `gender` (`gender_id`, `gender_name`) VALUES (1, 'Male'), (2, 'Female');

INSERT INTO `status` (`status_id`, `status`) VALUES (1, 'Active'), (2, 'Blocked');

INSERT INTO `month` (`month_id`, `month_name`) VALUES
(1, 'January'), (2, 'February'), (3, 'March'), (4, 'April'), (5, 'May'), (6, 'June'),
(7, 'July'), (8, 'August'), (9, 'September'), (10, 'October'), (11, 'November'), (12, 'December');

INSERT INTO `admin_categories` (`id`, `ad_cat_name`) VALUES
(1, 'Dashboard'), (2, 'Products'), (3, 'History'), (5, 'Users'),
(6, 'Shops'), (7, 'Admins'), (8, 'Orders'), (9, 'Home');
