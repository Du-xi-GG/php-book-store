-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for knjizara
CREATE DATABASE IF NOT EXISTS `knjizara` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;
USE `knjizara`;

-- Dumping structure for table knjizara.book
CREATE TABLE IF NOT EXISTS `book` (
  `book_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(150) DEFAULT NULL,
  `genre` enum('Roman','Drama','Triler','Traktat','Misterija','Manga','Naučna fantastika','Fikcija','Fantazija','Ljubavni roman','Biografija','Istorijski roman','Horor','Avantura','Klasika','Kriminalisticki roman','Poezija','Esej','Naučna literatura') DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table knjizara.book: ~26 rows (approximately)
INSERT INTO `book` (`book_id`, `title`, `author`, `genre`, `price`, `stock`, `description`, `image`) VALUES
	(3, 'The Hobbit', 'J.R.R. Tolkien', 'Fantazija', 14.50, 5, 'Avanture hobita Bilba Baginsa.', 'the_hobbit.PNG'),
	(7, 'Moby Dick', 'Herman Melville', 'Klasika', 15.00, 3, 'Ep o lovu na belog kita.', 'moby_dick.PNG'),
	(8, 'War and Peace', 'Leo Tolstoy', 'Klasika', 20.00, 2, 'Ep o ruskoj istoriji i ratu.', 'war_and_peace.PNG'),
	(9, 'Crime and Punishment', 'Fyodor Dostoevsky', 'Klasika', 12.00, 5, 'Psihološki roman o zločinu.', 'crime_and_punishment.PNG'),
	(10, 'The Alchemist', 'Paulo Coelho', 'Fikcija', 10.00, 10, 'Priča o potrazi za smislom života.', 'the_alchemist.PNG'),
	(11, 'The Da Vinci Code', 'Dan Brown', 'Triler', 13.50, 9, 'Napeti triler o tajnama religije.', 'the_davinci_code.PNG'),
	(12, 'Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 'Fantazija', 16.00, 15, 'Početak čarobnjačke sage.', 'harry_potter_philosopher_stone.PNG'),
	(14, 'The Book Thief', 'Markus Zusak', 'Istorijski roman', 11.99, 7, 'Priča o devojčici u Drugom svetskom ratu.', 'the_book_thief.PNG'),
	(15, 'The Girl with the Dragon Tattoo', 'Stieg Larsson', 'Triler', 14.00, 6, 'Napeti nordijski triler.', 'dragon_tatto.PNG'),
	(27, 'Season of Storm', 'Andrzej Sapkowski', 'Fantazija', 14.99, 15, 'Samostalna priča smeštena između priča iz The Last Wish, gde Geralt gubi svoje čuvene mačeve i kreće u potragu kroz haotičan svet korupcije i magije.', 'season_of_storm.PNG'),
	(28, 'The Last Wish', 'Andrzej Sapkowski', 'Fantazija', 14.99, 11, 'Последња жеља је прва од две збирке приповедака, претходних саге о Вешцу, коју је написао пољски писац фантастике Анджеј Сапковски.', 'the_last_wish.PNG'),
	(29, 'Sword of Destiny', 'Andrzej Sapkowski', 'Fantazija', 14.99, 10, 'Druga zbirka priča koja uvodi ključne likove poput Ciri i pokazuje sudbinu kao centralni motiv u Geraltovom životu.\r\n\r\n', 'sword_of_destiny.PNG'),
	(46, 'Blood of Elves', 'Andrzej Sapkowski', 'Fantazija', 14.99, 10, 'Prva kompletna priča romana; Geralt postaje zaštitnik mlade Ciri, naslednice trona, dok se svet suočava sa ratom i haosom.', 'blood_of_elves.PNG'),
	(47, 'Time of Contempt', 'Andrzej Sapkowski', 'Fantazija', 14.99, 9, 'Političke tenzije eskaliraju, a Ciri je prisiljena da se sama nosi sa svojim sudbinski određenim moćima.', 'time_of_contempt.PNG'),
	(48, 'Baptism of Fire', 'Andrzej Sapkowski', 'Fantazija', 14.99, 8, 'Geralt kreće u misiju da pronađe Ciri, uz pomoć šarenolike grupe saveznika. Rat sve više zahvata kontinent.', 'baptism_of_fire.PNG'),
	(49, 'The Tower of The Swallow', 'Andrzej Sapkowski', 'Fantazija', 14.99, 7, 'Ciri beži od progonitelja dok pokušava da pronađe mesto koje joj pripada u svetu. Sudbina je neumoljiva.', 'tower_of_swallow.PNG'),
	(50, 'The Lady of The Lake', 'Andrzej Sapkowski', 'Fantazija', 14.99, 6, 'Vrhunski kraj sage o Witcheru. Sudbine Geralta, Ciri i Yennefer se isprepliću u epskom, tragičnom završetku.', 'lady_of_the_lake.PNG'),
	(51, 'The art of war', 'Sun Tzu', 'Traktat', 21.55, 20, 'Умеће ратовања је кинески војни трактат', 'art_of_war.PNG'),
	(52, 'Naruto', 'Masashi Kishimoto', 'Manga', 8.99, 10, 'Avanture mladog nindze', 'naruto.PNG'),
	(53, 'One Piece', 'Eiichiro Oda', 'Manga', 8.99, 5, 'Prica o piratima i blagom', 'one_piece.PNG'),
	(54, 'Assassination Classroom', 'Yusei Matsui', 'Manga', 8.99, 4, 'Tajanstveno biće koje je uništilo mesec postaje učitelj razredu otpadnika i daje im neobičan zadatak – da ga ubiju pre kraja školske godine, ili će uništiti Zemlju. Ispod humora krije se priča o odrastanju, vrednostima i ličnom rastu.', 'assassination_classroom.PNG'),
	(55, 'Demon Slayer', 'Koyoharu Gotouge', 'Manga', 8.99, 3, 'Nakon što mu demoni ubiju porodicu, a sestra mu postane demon, Tanjiro Kamado postaje lovac na demone. Kroz emotivnu i borbenu priču, on se bori za čovečanstvo i pokušava da spasi svoju sestru.', 'demon_slayer.PNG'),
	(57, 'Versatile Mage', 'Chaos (Luan)', 'Manga', 6.99, 11, 'Mo Fan, običan srednjoškolac, budi se u svetu gde nauka više ne postoji — magija je sve. Iako mu se u početku svi podsmevaju, on otkriva da poseduje retku sposobnost da koristi više elemenata magije istovremeno. Dok svet biva ugrožen čudovištima i mračnim silama, Mo Fan se uzdiže od siromašnog učenika do moćnog maga.', 'versatile_mage.PNG'),
	(58, 'Fairy Tail', 'Hiro Mashima', 'Manga', 7.99, 7, 'Prati avanture čarobnjaka iz ceha Fairy Tail, posebno Natsu Dragneela i Lucy Heartfilije. Akcija, humor i prijateljstvo vode kroz svet ispunjen magijom, legendama i epskim bitkama.', 'Fairy_tail.PNG'),
	(59, 'Solo Leveling', 'Chugong', 'Manga', 10.99, 2, 'Sung Jin-Woo, najslabiji lovac iz Koreje, postaje "igrač" misterioznog sistema koji mu omogućava da postane sve jači. Kroz smrtonosne tamnice i krvave borbe, on se razvija od potpunog amatera do najmoćnijeg čoveka na svetu, otkrivajući pri tom i tamne tajne koje prete da unište svet.', 'solo_leveling.PNG'),
	(63, 'Pride and prejudice', 'Jane Austen', 'Roman', 17.00, 10, 'Roman prati život Elizabeth Bennet, inteligentne i duhovite mlade žene, koja se suočava sa pritiscima društva oko udaje i statusa. Kada upozna ponosnog i zatvorenog g. Darcyja, između njih se razvija složen odnos prepun nesporazuma, predrasuda i ličnog rasta. Roman istražuje teme ljubavi, braka, klase i društvenih očekivanja.', 'pride_and_prejudice.PNG');

-- Dumping structure for table knjizara.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `book_id` int(10) unsigned NOT NULL,
  `created_at` date DEFAULT current_timestamp(),
  `total` decimal(10,2) unsigned DEFAULT NULL,
  `quantity` int(10) DEFAULT 1,
  PRIMARY KEY (`order_id`) USING BTREE,
  KEY `fk_orders_book_id` (`book_id`),
  KEY `fk_orders_user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table knjizara.orders: ~1 rows (approximately)
INSERT INTO `orders` (`order_id`, `user_id`, `book_id`, `created_at`, `total`, `quantity`) VALUES
	(46, 13, 11, '2025-06-26', 40.50, 3);

-- Dumping structure for table knjizara.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_items_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `book_id` int(10) unsigned NOT NULL,
  `quantity` int(10) DEFAULT NULL,
  `price` int(10) DEFAULT NULL,
  PRIMARY KEY (`order_items_id`),
  KEY `fk_book_book_id` (`book_id`),
  KEY `fk_orders_order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table knjizara.order_items: ~0 rows (approximately)

-- Dumping structure for table knjizara.user
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role` enum('1','2') DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `aktivan` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_user` (`email`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table knjizara.user: ~10 rows (approximately)
INSERT INTO `user` (`user_id`, `role`, `username`, `password`, `email`, `aktivan`) VALUES
	(1, '1', 'Dusan Milosevic', '123', 'd.milosevic@example.com', '1'),
	(2, '2', 'korisnik1', '123', 'korisnik1@example.com', '1'),
	(3, '2', 'korisnik2', 'lozinka2', 'korisnik2@example.com', '0'),
	(7, '2', 'korisnik3', 'lozinka3', 'korisnik3@example.com', '1'),
	(8, '2', 'korisnik4', 'lozinka4', 'korisnik4@example.com', '1'),
	(9, '2', 'Dusan Markovic', '123', 'dmarkovic@example.com', '1'),
	(10, '2', 'Petar Petrovic', '123', 'ppetrovic@example.com', '1'),
	(11, '1', 'Lazar Milosavljevic', '123', 'lmilosavljevic@example.com', '1'),
	(12, '2', 'Dejan Milosevic', '123', 'dmilosevic@example.com', '0'),
	(13, '2', 'Marko Markovic', '123', 'mmarkovic@example.com', '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
