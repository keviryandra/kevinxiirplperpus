/*
SQLyog Trial v13.1.8 (64 bit)
MySQL - 10.4.32-MariaDB : Database - perpustakaan
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`perpustakaan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `perpustakaan`;

/*Table structure for table `anggota` */

DROP TABLE IF EXISTS `anggota`;

CREATE TABLE `anggota` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `user_id` int(50) DEFAULT NULL,
  `nis` varchar(120) DEFAULT NULL,
  `kelas` varchar(120) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `anggota` */

insert  into `anggota`(`id`,`user_id`,`nis`,`kelas`,`alamat`,`status`) values 
(3,6,'23212342122','XII RPL','KOTWIS ADA','aktif'),
(4,7,'231313131444','XII RPL','ADA','aktif'),
(6,9,'2313131314443','xiiii','da','aktif');

/*Table structure for table `buku` */

DROP TABLE IF EXISTS `buku`;

CREATE TABLE `buku` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `kode_buku` varchar(120) DEFAULT NULL,
  `judul` varchar(120) DEFAULT NULL,
  `pengarang` varchar(120) DEFAULT NULL,
  `penerbit` varchar(120) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `stok` int(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `buku` */

insert  into `buku`(`id`,`kode_buku`,`judul`,`pengarang`,`penerbit`,`tahun`,`stok`) values 
(4,'BK-001','ADALAH POKOKNYAA','YOEL','KEVINNN',2026,999999);

/*Table structure for table `peminjaman` */

DROP TABLE IF EXISTS `peminjaman`;

CREATE TABLE `peminjaman` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `anggota_id` int(50) DEFAULT NULL,
  `tgl_pinjam` date DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `peminjaman` */

insert  into `peminjaman`(`id`,`anggota_id`,`tgl_pinjam`,`tgl_kembali`,`status`) values 
(6,3,'2026-03-05','2026-03-06','dikembalikan'),
(5,4,'2026-03-04','2026-03-06','dikembalikan'),
(4,2,'2026-03-04','2026-03-06','dikembalikan'),
(7,3,'2026-03-05','2026-04-05','dikembalikan'),
(8,4,'2026-03-05','2026-03-06','dikembalikan');

/*Table structure for table `peminjaman_detail` */

DROP TABLE IF EXISTS `peminjaman_detail`;

CREATE TABLE `peminjaman_detail` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `peminjaman_id` int(50) DEFAULT NULL,
  `buku_id` int(50) DEFAULT NULL,
  `qty` int(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `peminjaman_detail` */

insert  into `peminjaman_detail`(`id`,`peminjaman_id`,`buku_id`,`qty`) values 
(6,6,4,40),
(5,5,4,1),
(4,4,3,1),
(7,7,4,2),
(8,8,4,1);

/*Table structure for table `pengembalian` */

DROP TABLE IF EXISTS `pengembalian`;

CREATE TABLE `pengembalian` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `peminjaman_id` int(50) DEFAULT NULL,
  `tgl_pengembalian` date DEFAULT NULL,
  `denda` decimal(10,0) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `pengembalian` */

insert  into `pengembalian`(`id`,`peminjaman_id`,`tgl_pengembalian`,`denda`) values 
(1,1,'2026-02-27',0),
(2,2,'2026-02-28',5000),
(3,3,'2026-02-28',0),
(4,2,'2026-03-04',25000),
(5,4,'2026-03-20',0),
(6,5,'2500-03-30',0),
(7,6,'2026-03-30',0),
(8,7,'2026-04-30',0),
(9,8,'2026-03-07',0);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) DEFAULT NULL,
  `username` varchar(120) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `role` enum('admin','siswa') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`nama`,`username`,`password`,`role`,`created_at`) values 
(3,'admin','admin','$2y$10$Y61F9p5II642ALu/uOK/ou27SrmAEkh61vuFQikBLOOZLe/Q/Htka','admin',NULL),
(7,'KEVIN CURUT','vin','$2y$10$6pDNtjqBAGL8TRiBkFQs3eJBWbOqSHTX6dAUVYWbAaI8Gz5udkAiS','siswa',NULL),
(6,'KENZOO','kenzo','$2y$10$dBRJw5k1sPdTtngVdIeh5.g8yj8K8eXrw5isIohDP9A0zQzPA6SXu','siswa',NULL),
(9,'ada','ada','$2y$10$c//WzNjg2zphZgT32ELL/.TFporGw0KWS8eSRg9QmBT/iPamb1XBW','siswa',NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
