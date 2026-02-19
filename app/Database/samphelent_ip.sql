/*
SQLyog Ultimate v8.82 
MySQL - 5.5.5-10.4.22-MariaDB : Database - ip_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ip_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `ip_db`;

/*Table structure for table `abouts` */

DROP TABLE IF EXISTS `abouts`;

CREATE TABLE `abouts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) DEFAULT NULL,
  `contact` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `facebook` varchar(200) DEFAULT NULL,
  `twitter` varchar(200) DEFAULT NULL,
  `instegram` varchar(200) DEFAULT NULL,
  `linkin` varchar(200) DEFAULT NULL,
  `youtube` varchar(200) DEFAULT NULL,
  `mission` varchar(255) DEFAULT NULL,
  `vission` text DEFAULT NULL,
  `org_name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `location_map` varchar(500) DEFAULT NULL,
  `slider_type` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `abouts` */

insert  into `abouts`(`id`,`logo`,`contact`,`email`,`facebook`,`twitter`,`instegram`,`linkin`,`youtube`,`mission`,`vission`,`org_name`,`description`,`address`,`image`,`location_map`,`slider_type`,`created_at`,`updated_at`) values (1,'ip.jpg','17880455','wangzin53@gmail.com','facebook','twitter','instegram','linkedin','youtube','Sr. Programmer / Full stake developer','I am full stake developer in java (spring and spring boot with jobss and tomcat server) and PHP (Laravel and Codeignitor with Ngnix and Xampp servers), Mariadb and MySql (Database clustering with Maxscale).\r\n\r\nFor the frontend, I am fluent in Vuejs, html, Javascript and jQuery, Css.','Tshewang Tenzin','<p style=\"text-align:justify\"><br></p>','Chubachu,Thimphu, Bhutan','getCitizenImage11606003497.png',NULL,'Image',NULL,NULL);

/*Table structure for table `contact` */

DROP TABLE IF EXISTS `contact`;

CREATE TABLE `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contact` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `contact` */

/*Table structure for table `files` */

DROP TABLE IF EXISTS `files`;

CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `linked` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

/*Data for the table `files` */

/*Table structure for table `menus` */

DROP TABLE IF EXISTS `menus`;

CREATE TABLE `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `has_submenu` enum('No','Yes') DEFAULT 'No',
  `name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

/*Data for the table `menus` */

insert  into `menus`(`id`,`has_submenu`,`name`,`description`,`image`,`created_at`,`updated_at`) values (6,'Yes','Pages',NULL,NULL,'2023-09-05 03:24:29',NULL),(7,'No','Page','','','2023-09-05 03:25:23',NULL);

/*Table structure for table `pages` */

DROP TABLE IF EXISTS `pages`;

CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

/*Data for the table `pages` */

/*Table structure for table `sliders` */

DROP TABLE IF EXISTS `sliders`;

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sliders` */

insert  into `sliders`(`id`,`name`,`description`,`image`,`created_at`,`updated_at`) values (4,'About Myself','By profession, I am a web application developer for the last 8 years. I was using java and php as developing language and spring, laravel, codeignitor as development framework. I have also implemented micro-services in php using lumen and laravel framework','ip.jpg','2023-08-02 07:06:55','2023-09-18 05:39:30'),(6,'Make time','Playing with Dogs and other animals feels refreshed and love it. you should also try instead of running away from them','110121.jpg','2023-09-05 03:58:21','2023-09-20 03:37:11');

/*Table structure for table `submenus` */

DROP TABLE IF EXISTS `submenus`;

CREATE TABLE `submenus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

/*Data for the table `submenus` */

insert  into `submenus`(`id`,`menu_id`,`name`,`description`,`image`,`created_at`,`updated_at`) values (5,6,'Page 1','','','2023-09-05 03:24:54',NULL);

/*Table structure for table `t_mail_template` */

DROP TABLE IF EXISTS `t_mail_template`;

CREATE TABLE `t_mail_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(100) DEFAULT NULL,
  `mail_template` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `t_mail_template` */

insert  into `t_mail_template`(`id`,`type`,`mail_template`) values (1,'complain_reply','<body>\r\n	<h2 style=\"background: green;  text-align: center; color:white\">Response for your Complaint</h2>\r\n<P style=\"FONT-SIZE: 10pt; MARGIN-BOTTOM: 5pt; FONT-FAMILY: ARIAL; MARGIN-TOP: 0pt\">\r\n    <TABLE style=\"width:100%\" cellSpacing=0 cellPadding=0 border=0>\r\n		<TBODY>\r\n			\r\n			<TR>\r\n				<TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 480px; PADDING-LEFT: 20px\" vAlign=top>\r\n					<p>##BODY##</p>\r\n					<BR />\r\n					Best regards<BR />\r\n					<STRONG style=\"FONT-SIZE: 15pt; FONT-FAMILY: Arial Black\">\r\n					\r\n					Bhutan Trust Fund</STRONG><BR />\r\n					<TABLE style=\"WIDTH: 255px\" cellSpacing=0 cellPadding=0 border=0>\r\n						<TBODY>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Phone:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top><STRONG>###PHONE###</STRONG></TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Email:</TD>\r\n							  <TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 175px\" vAlign=top><A style=\"FONT-SIZE: 9pt; TEXT-DECORATION: none; COLOR: #000000\" href=\"###EMAIL###\"><STRONG>###EMAIL###</STRONG></A>\r\n							  </TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Website:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top>\r\n							  <A style=\"FONT-SIZE: 9pt; TEXT-DECORATION: none; COLOR: #000000\" href=\"###WEBSITELINK###\"><STRONG>###WEBSITENAME###</STRONG></A></TD>\r\n							</TR>\r\n						</TBODY>\r\n					</TABLE>\r\n				</TD>\r\n			</TR>\r\n		</TBODY>\r\n	</TABLE>\r\n</P>\r\n</body>'),(2,'complain_lodge','<body>\r\n	<h2 style=\"background: green;  text-align: center; color:white\">Notification for Complaint</h2>\r\n	\r\n<P style=\"FONT-SIZE: 10pt; MARGIN-BOTTOM: 5pt; FONT-FAMILY: ARIAL; MARGIN-TOP: 0pt\">\r\n    <TABLE style=\"width:100%\" cellSpacing=0 cellPadding=0 border=0>\r\n		<TBODY>\r\n			\r\n			<TR>\r\n				<TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 480px; PADDING-LEFT: 20px\" vAlign=top>\r\n					<p>##BODY##</p>\r\n					<BR />\r\n					<STRONG style=\"FONT-SIZE: 15pt; FONT-FAMILY: Arial Black\">\r\n					<TABLE style=\"WIDTH: 255px\" cellSpacing=0 cellPadding=0 border=0>\r\n						<TBODY>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Name:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top><STRONG>###NAME###</STRONG></TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Phone:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top><STRONG>###PHONE###</STRONG></TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Email:</TD>\r\n							  <TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 175px\" vAlign=top><A style=\"FONT-SIZE: 9pt; TEXT-DECORATION: none; COLOR: #000000\" href=\"###EMAIL###\"><STRONG>###EMAIL###</STRONG></A>\r\n							  </TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top colspan=\"2\">\r\n								<a href=\"https://bhutantrustfund.bt/login\" target=\"_blank\"><button style=\"\r\n								border-radius: 10px;\r\n			background-color: #dbc73a;\r\n			color: white;\r\n			padding: 5px;\r\n			text-align: center;\r\n			text-decoration: none;\r\n			display: inline-block;\r\n			font-size: 16px;\r\n			margin: 5px 2px;\r\n			width: 100%;\r\n								\">Visite site for full details</button></a>\r\n							  </TD>							  \r\n							</TR>\r\n						</TBODY>\r\n					</TABLE>\r\n				</TD>\r\n			</TR>\r\n		</TBODY>\r\n	</TABLE>\r\n</P>\r\n</body>'),(3,'contact','<body>\r\n	<h2 style=\"background: green;  text-align: center; color:white\">Message from Contact Form</h2>\r\n	\r\n<P style=\"FONT-SIZE: 10pt; MARGIN-BOTTOM: 5pt; FONT-FAMILY: ARIAL; MARGIN-TOP: 0pt\">\r\n    <TABLE style=\"width:100%\" cellSpacing=0 cellPadding=0 border=0>\r\n		<TBODY>\r\n			\r\n			<TR>\r\n				<TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 480px; PADDING-LEFT: 20px\" vAlign=top>\r\n					<p>##BODY##</p>\r\n					<BR />\r\n					<STRONG style=\"FONT-SIZE: 15pt; FONT-FAMILY: Arial Black\">\r\n					<TABLE style=\"WIDTH: 255px\" cellSpacing=0 cellPadding=0 border=0>\r\n						<TBODY>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Name:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top><STRONG>###NAME###</STRONG></TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Phone:</TD>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 175px; COLOR: #000000\" vAlign=top><STRONG>###PHONE###</STRONG></TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top>Email:</TD>\r\n							  <TD style=\"FONT-SIZE: 10pt; FONT-FAMILY: Arial; WIDTH: 175px\" vAlign=top><A style=\"FONT-SIZE: 9pt; TEXT-DECORATION: none; COLOR: #000000\" href=\"###EMAIL###\"><STRONG>###EMAIL###</STRONG></A>\r\n							  </TD>\r\n							</TR>\r\n							<TR>\r\n							  <TD style=\"FONT-SIZE: 9pt; FONT-FAMILY: Arial; WIDTH: 80px; COLOR: #000000\" vAlign=top colspan=\"2\">\r\n								<a href=\"https://bhutantrustfund.bt/login\" target=\"_blank\"><button style=\"\r\n								border-radius: 10px;\r\n			background-color: #dbc73a;\r\n			color: white;\r\n			padding: 5px;\r\n			text-align: center;\r\n			text-decoration: none;\r\n			display: inline-block;\r\n			font-size: 16px;\r\n			margin: 5px 2px;\r\n			width: 100%;\r\n								\">Visite site for full details</button></a>\r\n							  </TD>							  \r\n							</TR>\r\n						</TBODY>\r\n					</TABLE>\r\n				</TD>\r\n			</TR>\r\n		</TBODY>\r\n	</TABLE>\r\n</P>\r\n</body>');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(244) NOT NULL,
  `password` varchar(244) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `contact_number` varchar(25) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `status` enum('1','0') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `last_updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `users` */

insert  into `users`(`id`,`email`,`password`,`user_name`,`contact_number`,`description`,`role_id`,`status`,`created_at`,`last_updated_at`) values (1,'12345','$2y$10$NvBXwteIGWGGK7d.PMFpkOUu1YEd13LIQ9Wb5XI5YeQDZ.nqOJLiy','Admini','12312312','estsdfasdf',1,'1',NULL,NULL),(2,'321','$2y$10$ws32f4QnpEzzUWh5O7nk4uolRjOjWvFZAo7rkkgxldnyPmE.dt.da','Complain User',NULL,NULL,2,'1',NULL,NULL),(3,'singye@bhutantrustfund.bt ','$2y$10$ws32f4QnpEzzUWh5O7nk4uolRjOjWvFZAo7rkkgxldnyPmE.dt.da','Complain User','12312312','test	',2,'1',NULL,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
