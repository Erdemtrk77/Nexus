-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: sql302.infinityfree.com
-- Üretim Zamanı: 18 Haz 2026, 17:31:40
-- Sunucu sürümü: 11.4.12-MariaDB
-- PHP Sürümü: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `if0_41331608_nexus_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `doktorlar`
--

CREATE TABLE `doktorlar` (
  `id` int(11) NOT NULL,
  `personel_id` int(11) NOT NULL,
  `poliklinik_id` int(11) NOT NULL,
  `unvan` varchar(50) DEFAULT 'Uzm. Dr.',
  `diploma_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `doktorlar`
--

INSERT INTO `doktorlar` (`id`, `personel_id`, `poliklinik_id`, `unvan`, `diploma_no`) VALUES
(1, 1, 1, 'Hacettepe Tıp Mezunu Uzman', 'DIP-ELIF'),
(2, 2, 4, 'Gazi Tıp Mezunu Uzman', 'DIP-AHMET'),
(3, 3, 5, 'Ege Tıp Mezunu Uzman', 'DIP-ZEYNEP'),
(4, 4, 6, 'Ankara Tıp Mezunu Uzman', 'DIP-CAN'),
(5, 5, 7, 'Cerrahpaşa Tıp Mezunu Uzman', 'DIP-MEHMET'),
(6, 6, 8, 'Marmara Tıp Mezunu Uzman', 'DIP-AYSE'),
(7, 7, 9, 'Dokuz Eylül Tıp Mezunu Uzman', 'DIP-BURAK'),
(8, 8, 10, 'Akdeniz Tıp Mezunu Uzman', 'DIP-SELIN'),
(9, 9, 11, 'İstanbul Tıp Mezunu Uzman', 'DIP-ASLI'),
(10, 10, 12, 'Marmara Diş Mezunu Uzman', 'DIP-KEMAL'),
(11, 11, 13, 'Ankara Diş Mezunu Uzman', 'DIP-MERVE'),
(12, 12, 14, 'GATA Tıp Mezunu Uzman', 'DIP-HAKAN'),
(13, 13, 15, 'Çukurova Tıp Mezunu Uzman', 'DIP-PELIN'),
(14, 14, 16, 'Ege Tıp Mezunu Uzman', 'DIP-TARIK'),
(15, 15, 17, 'Koç Tıp Mezunu Uzman', 'DIP-CANSU');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `faturalar`
--

CREATE TABLE `faturalar` (
  `id` int(11) NOT NULL,
  `hasta_id` int(11) NOT NULL,
  `yatis_id` int(11) DEFAULT NULL,
  `toplam_tutar` decimal(10,2) NOT NULL,
  `fatura_tarihi` datetime NOT NULL,
  `durum` varchar(50) NOT NULL DEFAULT 'Ödenmedi' COMMENT 'Ödendi, Ödenmedi, İptal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hastalar`
--

CREATE TABLE `hastalar` (
  `id` int(11) NOT NULL,
  `tc_kimlik` char(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `cinsiyet` enum('Erkek','Kadın','Belirtilmemiş') DEFAULT 'Belirtilmemiş',
  `dogum_tarihi` date DEFAULT NULL,
  `telefon` varchar(15) NOT NULL,
  `kan_grubu` varchar(5) DEFAULT NULL,
  `adres` text DEFAULT NULL,
  `kayit_tarihi` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `hastalar`
--

INSERT INTO `hastalar` (`id`, `tc_kimlik`, `ad_soyad`, `cinsiyet`, `dogum_tarihi`, `telefon`, `kan_grubu`, `adres`, `kayit_tarihi`) VALUES
(1, '12345678912', 'osman gültekin', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-02 11:27:00'),
(2, '14586758453', 'ahmet büyük', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-02 11:39:41'),
(3, '12345678919', 'cehennem bal', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-02 13:22:37'),
(4, '19031903119', 'ahmet cuma çiçek', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-02 16:26:55'),
(5, '10979390688', 'ahmet cuma çiçek', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-02 16:28:31'),
(8, '88888888888', 'mustafa taş', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 08:11:15'),
(16, '10598765435', 'hasan ali bayar', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 10:05:08'),
(17, '11111111111', 'ahmet çiçek', 'Belirtilmemiş', '2026-06-01', '09381274596', NULL, NULL, '2026-04-03 13:00:08'),
(18, '10598765436', 'Rabia Çakıl', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 15:36:11'),
(19, '10598765437', 'Ali Buğra Köroğlu', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 15:39:33'),
(20, '10598765438', 'İlker sait nacar', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 16:04:24'),
(21, '10016418416', 'abdulsamet tolay', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 16:06:56'),
(22, '22222222222', 'Rabia Reis', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-03 16:55:28'),
(23, '10598765439', 'Halil Demir', 'Belirtilmemiş', '2026-04-09', '05413059968', NULL, NULL, '2026-04-03 17:08:44'),
(28, '10598765452', 'Vedat Demir', 'Belirtilmemiş', '2026-04-03', '05444766483', NULL, NULL, '2026-04-03 17:59:39'),
(29, '10598765445', 'Canberk Dangal', 'Belirtilmemiş', '2026-04-05', '05444766483', NULL, NULL, '2026-04-04 07:01:45'),
(30, '10520697651', 'Oktay kaynar', 'Belirtilmemiş', '2026-04-04', '05444766489', NULL, NULL, '2026-04-04 09:50:57'),
(31, '10875648931', 'Kadir Tuz', 'Belirtilmemiş', '2026-04-16', '05438967596', NULL, NULL, '2026-04-04 10:39:30'),
(32, '10598765461', 'Erdener Sarı', 'Belirtilmemiş', '2017-01-12', '05444766489', NULL, NULL, '2026-04-04 10:43:19'),
(33, '10598765493', 'Ülkü Kar', 'Belirtilmemiş', '2026-04-17', '05449388858', NULL, NULL, '2026-04-04 10:45:27'),
(34, '10598765475', 'Ersoy Ulubey', 'Belirtilmemiş', '2024-06-15', '05444766483', NULL, NULL, '2026-04-04 10:49:36'),
(35, '10798765434', 'Pelin Can', 'Belirtilmemiş', '2024-11-14', '05478648375', NULL, NULL, '2026-04-04 11:02:51'),
(36, '10598765394', 'Hayri Kaçar', 'Belirtilmemiş', '2026-04-04', '05479658357', NULL, NULL, '2026-04-04 11:04:15'),
(37, '10598765411', 'Kadir Hoca', 'Belirtilmemiş', '2026-04-04', '05476983572', NULL, NULL, '2026-04-04 11:10:42'),
(38, '41485178451', 'sametin babası', 'Belirtilmemiş', '2021-03-17', '05413642134', NULL, NULL, '2026-04-04 12:24:20'),
(39, '00000000000', 'Rabia Reis', 'Belirtilmemiş', '2005-09-04', '05352537270', NULL, NULL, '2026-04-04 12:59:34'),
(40, '40597687543', 'Basri Bey', 'Belirtilmemiş', '2026-04-17', '05444766483', NULL, NULL, '2026-04-05 10:25:37'),
(41, '10132598754', 'Ahmet Kaçar', 'Belirtilmemiş', '2017-01-12', '05428039967', NULL, NULL, '2026-04-05 10:29:32'),
(42, '20341236578', 'Cabbar Küçük', 'Belirtilmemiş', '2026-04-17', '05444746768', NULL, NULL, '2026-04-05 10:32:44'),
(43, '33333333333', 'Rabia Reis', 'Belirtilmemiş', '1223-02-12', '05424576121', NULL, NULL, '2026-04-06 09:25:53'),
(44, '40342687654', 'hakkı bulut', 'Belirtilmemiş', '2015-01-09', '05444766985', NULL, NULL, '2026-04-06 14:06:53'),
(45, '43178843136', 'ulaş güngör', 'Belirtilmemiş', '1966-12-18', '05456087012', NULL, NULL, '2026-04-06 22:01:26'),
(46, '10936547835', 'Ömür Türk', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-06 22:44:24'),
(47, '90836547894', 'Hakan Bal', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-07 12:25:30'),
(48, '10936547837', 'Osman Cadı', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-07 13:09:01'),
(49, '55555555539', 'ZEYNEL g', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-07 14:46:09'),
(50, '10965478935', 'Rabia Tripus', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-04-08 12:55:56'),
(51, '33332323231', 'ulaş güngör', 'Belirtilmemiş', '0000-00-00', '05421456722', NULL, NULL, '2026-04-29 23:45:31'),
(52, '99999999999', 'osman gültekin', 'Belirtilmemiş', '2005-05-13', '05444766493', NULL, NULL, '2026-05-05 11:49:00'),
(53, '31313131331', 'Ömürü götten', 'Belirtilmemiş', '2026-05-14', '05311313133', NULL, NULL, '2026-05-06 10:07:46'),
(54, '13654789654', 'Hakan Hakalmaz', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-06-08 15:32:08'),
(55, '10936547836', 'alim beyazdere', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-06-08 20:54:33'),
(56, '12368745912', 'ulaş canca', 'Belirtilmemiş', NULL, '', NULL, NULL, '2026-06-08 21:26:54'),
(57, '36547893512', 'Hayri Candan', 'Belirtilmemiş', '2024-01-08', '05444696482', NULL, NULL, '2026-06-08 22:06:57'),
(58, '11222379300', 'gül demet tanırlı', 'Belirtilmemiş', '2006-03-01', '05459454612', NULL, NULL, '2026-06-16 11:50:43');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hemsireler`
--

CREATE TABLE `hemsireler` (
  `id` int(11) NOT NULL,
  `poliklinik_id` int(11) NOT NULL COMMENT 'Hangi serviste nöbetçi',
  `personel_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `hemsireler`
--

INSERT INTO `hemsireler` (`id`, `poliklinik_id`, `personel_id`) VALUES
(1, 4, 22),
(2, 6, 23),
(3, 8, 24),
(4, 1, 25),
(5, 7, 26),
(6, 11, 27),
(7, 9, 28),
(8, 16, 29),
(9, 10, 30),
(10, 5, 31),
(11, 15, 32),
(12, 14, 33);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ik_basvurular`
--

CREATE TABLE `ik_basvurular` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `tc_kimlik` varchar(11) NOT NULL,
  `telefon` varchar(20) NOT NULL,
  `departman` varchar(50) NOT NULL,
  `tecrube_yil` int(11) NOT NULL,
  `cv_notu` text DEFAULT NULL,
  `cv_dosya` varchar(255) DEFAULT NULL,
  `basvuru_tarihi` datetime NOT NULL,
  `durum` varchar(20) NOT NULL DEFAULT 'Bekliyor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ik_basvurular`
--

INSERT INTO `ik_basvurular` (`id`, `ad_soyad`, `tc_kimlik`, `telefon`, `departman`, `tecrube_yil`, `cv_notu`, `cv_dosya`, `basvuru_tarihi`, `durum`) VALUES
(1, 'kamil camcı', '80393654786', '054436578962', 'Temizlik', 1, '2 yıl temizlik personeli olarak çalıştım', NULL, '2026-04-14 20:13:08', 'Bekliyor'),
(2, 'Ömür Türk', '11111111111', '054436578962', 'Doktor', 2, 'yok', 'uploads/cv_1776353019_6310.pdf', '2026-04-16 11:23:39', 'Reddedildi'),
(3, 'ALİ BALTACI', '11213131313', '08888888888', 'Temizlik', 59, 'FELAKET PASPAF ATARIM. AKLIN ŞAŞAR. KİNG', 'uploads/cv_1780946121_5157.pdf', '2026-06-08 15:15:21', 'Onaylandı');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ik_personel`
--

CREATE TABLE `ik_personel` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `tc_kimlik` varchar(11) NOT NULL,
  `departman` varchar(50) NOT NULL,
  `gorev_alani` varchar(100) NOT NULL,
  `maas` decimal(10,2) NOT NULL,
  `ise_giris_tarihi` date NOT NULL,
  `kalan_izin` int(11) NOT NULL,
  `tecrube_yil` int(11) NOT NULL,
  `durum` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ik_personel`
--

INSERT INTO `ik_personel` (`id`, `ad_soyad`, `tc_kimlik`, `departman`, `gorev_alani`, `maas`, `ise_giris_tarihi`, `kalan_izin`, `tecrube_yil`, `durum`) VALUES
(1, 'Örnek Personel', '12345678901', 'Yönetim', 'Müdür', '25000.00', '2026-01-01', 14, 5, 'Aktif'),
(2, 'ALİ BALTACI', '11213131313', 'Temizlik', 'temizlikçi', '10.00', '2026-06-08', 14, 59, 'Aktif'),
(3, 'Dr. Elif Yılmaz', '22222222222', 'Doktor', 'Doktor', '860000.00', '2026-01-01', 14, 5, 'Aktif'),
(4, 'Dr. Ahmet Kaya', '33333333333', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(5, 'Dr. Zeynep Öztürk', '44444444444', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(6, 'Dr. Can Demir', '55555555555', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(7, 'Dr. Mehmet Şahin', '66666666666', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(8, 'Dr. Ayşe Yılmaz', '77777777777', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(9, 'Dr. Burak Akın', '88888888888', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(10, 'Dr. Selin Demirci', '99999999999', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(11, 'Dr. Aslı Çelik', '10101010101', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(12, 'Dt. Kemal Yücel', '12121212121', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(13, 'Dt. Merve Taş', '13131313131', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(14, 'Dr. Hakan Fidan', '14141414141', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(15, 'Dr. Pelin Su', '15151515151', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(16, 'Dr. Tarık Akan', '16161616161', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(17, 'Dr. Cansu Dere', '17171717171', 'Doktor', 'Doktor', '85000.00', '2026-01-01', 14, 5, 'Aktif'),
(18, 'Hemşire Büşra', '10000000001', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(19, 'Hemşire Ali', '10000000002', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(20, 'Hemşire Merve', '10000000003', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(21, 'Hemşire Hasan', '10000000004', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(22, 'Hemşire Derya', '10000000005', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(23, 'Hemşire Burcu', '10000000006', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(24, 'Hemşire Gizem', '10000000007', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(25, 'Hemşire Murat', '10000000008', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(26, 'Hemşire Seda', '10000000009', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(27, 'Hemşire Cemil', '10000000010', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(28, 'Hemşire Gamze', '10000000011', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif'),
(29, 'Hemşire Sinem', '10000000012', 'Hemşire', 'Hemşire', '45000.00', '2026-01-01', 14, 5, 'Aktif');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ilaclar`
--

CREATE TABLE `ilaclar` (
  `id` int(11) NOT NULL,
  `barkod` varchar(50) NOT NULL,
  `ilac_adi` varchar(150) NOT NULL,
  `ilac_tipi` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `muayeneler`
--

CREATE TABLE `muayeneler` (
  `id` int(11) NOT NULL,
  `randevu_id` int(11) NOT NULL,
  `hasta_sikayeti` text NOT NULL,
  `doktor_teshisi` text DEFAULT NULL,
  `doktor_notu` text DEFAULT NULL,
  `muayene_tarihi` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `personeller`
--

CREATE TABLE `personeller` (
  `id` int(11) NOT NULL,
  `tc_kimlik` char(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `rol` enum('Doktor','Hemşire','Vezne','Yönetici') NOT NULL,
  `telefon` varchar(15) DEFAULT NULL,
  `eposta` varchar(100) DEFAULT NULL,
  `sifre_hash` varchar(255) NOT NULL,
  `ise_giris_tarihi` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `personeller`
--

INSERT INTO `personeller` (`id`, `tc_kimlik`, `ad_soyad`, `rol`, `telefon`, `eposta`, `sifre_hash`, `ise_giris_tarihi`) VALUES
(1, '22222222222', 'Dr. Elif Yılmaz', 'Doktor', '05423069864', NULL, '123456', NULL),
(2, '33333333333', 'Dr. Ahmet Kaya', 'Doktor', NULL, NULL, '123456', NULL),
(3, '44444444444', 'Dr. Zeynep Öztürk', 'Doktor', NULL, NULL, '123456', NULL),
(4, '55555555555', 'Dr. Can Demir', 'Doktor', NULL, NULL, '123456', NULL),
(5, '66666666666', 'Dr. Mehmet Şahin', 'Doktor', NULL, NULL, '123456', NULL),
(6, '77777777777', 'Dr. Ayşe Yılmaz', 'Doktor', NULL, NULL, '123456', NULL),
(7, '88888888888', 'Dr. Burak Akın', 'Doktor', NULL, NULL, '123456', NULL),
(8, '99999999999', 'Dr. Selin Demirci', 'Doktor', NULL, NULL, '123456', NULL),
(9, '10101010101', 'Dr. Aslı Çelik', 'Doktor', NULL, NULL, '123456', NULL),
(10, '12121212121', 'Dt. Kemal Yücel', 'Doktor', NULL, NULL, '123456', NULL),
(11, '13131313131', 'Dt. Merve Taş', 'Doktor', NULL, NULL, '123456', NULL),
(12, '14141414141', 'Dr. Hakan Fidan', 'Doktor', NULL, NULL, '123456', NULL),
(13, '15151515151', 'Dr. Pelin Su', 'Doktor', NULL, NULL, '123456', NULL),
(14, '16161616161', 'Dr. Tarık Akan', 'Doktor', NULL, NULL, '123456', NULL),
(15, '17171717171', 'Dr. Cansu Dere', 'Doktor', NULL, NULL, '123456', NULL),
(16, '11111111111', 'Kurucu Patron', 'Yönetici', NULL, NULL, '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', NULL),
(22, '10000000001', 'Hemşire Büşra', 'Hemşire', NULL, NULL, '123456', NULL),
(23, '10000000002', 'Hemşire Ali', 'Hemşire', NULL, NULL, '123456', NULL),
(24, '10000000003', 'Hemşire Merve', 'Hemşire', NULL, NULL, '123456', NULL),
(25, '10000000004', 'Hemşire Hasan', 'Hemşire', NULL, NULL, '123456', NULL),
(26, '10000000005', 'Hemşire Derya', 'Hemşire', NULL, NULL, '123456', NULL),
(27, '10000000006', 'Hemşire Burcu', 'Hemşire', NULL, NULL, '123456', NULL),
(28, '10000000007', 'Hemşire Gizem', 'Hemşire', NULL, NULL, '123456', NULL),
(29, '10000000008', 'Hemşire Murat', 'Hemşire', NULL, NULL, '123456', NULL),
(30, '10000000009', 'Hemşire Seda', 'Hemşire', NULL, NULL, '123456', NULL),
(31, '10000000010', 'Hemşire Cemil', 'Hemşire', NULL, NULL, '123456', NULL),
(32, '10000000011', 'Hemşire Gamze', 'Hemşire', NULL, NULL, '123456', NULL),
(33, '10000000012', 'Hemşire Sinem', 'Hemşire', NULL, NULL, '123456', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `poliklinikler`
--

CREATE TABLE `poliklinikler` (
  `id` int(11) NOT NULL,
  `bolum_adi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `poliklinikler`
--

INSERT INTO `poliklinikler` (`id`, `bolum_adi`) VALUES
(13, 'Çocuk Diş Hekimi'),
(6, 'Dahiliye'),
(12, 'Diş Hekimi'),
(16, 'Genel Cerrahi'),
(17, 'Genetik ve Tüp Bebek'),
(5, 'Göğüs Hastalıkları'),
(9, 'Göz Hastalıkları'),
(11, 'Kadın Doğum'),
(1, 'Kardiyoloji'),
(10, 'KBB'),
(4, 'Nöroloji'),
(7, 'Ortopedi'),
(8, 'Pediatri'),
(15, 'Psikiyatri'),
(14, 'Radyoloji');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `randevular`
--

CREATE TABLE `randevular` (
  `id` int(11) NOT NULL,
  `hasta_id` int(11) NOT NULL,
  `doktor_id` int(11) NOT NULL,
  `randevu_tarihi` date NOT NULL,
  `randevu_saati` time NOT NULL,
  `durum` varchar(50) DEFAULT 'Bekliyor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `randevular`
--

INSERT INTO `randevular` (`id`, `hasta_id`, `doktor_id`, `randevu_tarihi`, `randevu_saati`, `durum`) VALUES
(3, 16, 15, '2026-04-03', '16:00:00', 'İptal'),
(4, 17, 14, '2026-04-03', '16:00:00', 'Tamamlandı'),
(5, 18, 13, '2026-04-10', '11:00:00', 'Tamamlandı'),
(6, 19, 8, '2026-04-03', '13:30:00', 'Bekliyor'),
(7, 17, 14, '2026-04-03', '15:00:00', 'Tamamlandı'),
(8, 20, 7, '2026-04-03', '15:30:00', 'İptal'),
(9, 21, 13, '2026-04-06', '14:00:00', 'İptal'),
(10, 21, 13, '2026-04-06', '10:00:00', 'Tamamlandı'),
(11, 22, 2, '2026-04-25', '13:30:00', 'İptal'),
(12, 23, 13, '2026-04-03', '16:00:00', 'İptal'),
(13, 23, 14, '2026-04-03', '15:30:00', 'İptal'),
(14, 23, 12, '2026-04-17', '15:00:00', 'Bekliyor'),
(15, 28, 14, '2026-04-03', '15:00:00', 'İptal'),
(16, 28, 14, '2026-04-03', '15:00:00', 'İptal'),
(17, 29, 7, '2026-04-04', '09:00:00', 'İptal'),
(18, 23, 7, '2026-04-04', '09:00:00', 'İptal'),
(20, 30, 15, '2026-04-04', '09:00:00', 'İptal'),
(23, 33, 2, '2026-04-29', '09:00:00', 'İptal'),
(24, 33, 13, '2026-04-29', '09:00:00', 'Bekliyor'),
(25, 34, 13, '2026-04-04', '16:00:00', 'Tamamlandı'),
(26, 34, 13, '2026-04-04', '14:30:00', 'İptal'),
(27, 35, 13, '2026-04-15', '16:00:00', 'Bekliyor'),
(28, 36, 3, '2026-04-15', '16:00:00', 'Bekliyor'),
(29, 37, 3, '2026-04-04', '09:00:00', 'İptal'),
(30, 23, 3, '2026-04-16', '16:00:00', 'Bekliyor'),
(31, 38, 9, '2026-04-04', '15:30:00', 'Bekliyor'),
(32, 39, 13, '2026-04-04', '16:00:00', 'İptal'),
(33, 34, 13, '2026-04-15', '16:00:00', 'Bekliyor'),
(34, 29, 13, '2026-04-05', '15:00:00', 'İptal'),
(35, 40, 13, '2026-04-05', '15:30:00', 'İptal'),
(36, 40, 12, '2026-04-05', '15:30:00', 'Bekliyor'),
(37, 41, 12, '2026-04-14', '15:00:00', 'Bekliyor'),
(38, 23, 1, '2026-04-05', '14:00:00', 'İptal'),
(39, 42, 9, '2026-04-05', '14:00:00', 'Bekliyor'),
(40, 43, 13, '2026-04-06', '14:30:00', 'İptal'),
(41, 44, 1, '2026-04-07', '09:00:00', 'İptal'),
(42, 45, 15, '2026-04-07', '13:30:00', 'İptal'),
(43, 45, 9, '2026-04-07', '16:00:00', 'Bekliyor'),
(44, 43, 1, '2026-04-30', '15:00:00', 'Tamamlandı'),
(45, 51, 1, '2026-05-04', '11:00:00', 'Tamamlandı'),
(46, 52, 3, '2026-05-06', '14:00:00', 'Bekliyor'),
(47, 53, 1, '2026-05-06', '14:30:00', 'Tamamlandı'),
(48, 53, 1, '2026-05-06', '14:00:00', 'İptal'),
(49, 17, 14, '2026-06-10', '15:00:00', 'İptal'),
(50, 43, 13, '2026-06-09', '11:30:00', 'Bekliyor'),
(51, 45, 6, '2026-06-09', '16:00:00', 'Bekliyor'),
(52, 57, 13, '2026-06-10', '09:00:00', 'Bekliyor'),
(53, 58, 13, '2026-06-16', '16:00:00', 'Bekliyor');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `receteler`
--

CREATE TABLE `receteler` (
  `id` int(11) NOT NULL,
  `yatis_id` int(11) NOT NULL,
  `hasta_id` int(11) NOT NULL,
  `ilac_adi` varchar(255) NOT NULL,
  `kullanim_talimati` varchar(255) NOT NULL,
  `tarih` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `receteler`
--

INSERT INTO `receteler` (`id`, `yatis_id`, `hasta_id`, `ilac_adi`, `kullanim_talimati`, `tarih`) VALUES
(1, 2, 46, 'Parol 500mg Tablet', 'Günde 1 Kez (Aç Karnına)', '2026-06-08 16:44:11');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tahliller`
--

CREATE TABLE `tahliller` (
  `id` int(11) NOT NULL,
  `muayene_id` int(11) NOT NULL,
  `tahlil_adi` varchar(100) NOT NULL,
  `sonuc` varchar(100) DEFAULT NULL,
  `referans_araligi` varchar(50) DEFAULT NULL,
  `durum` enum('Bekliyor','Sonuçlandı') DEFAULT 'Bekliyor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yataklar`
--

CREATE TABLE `yataklar` (
  `id` int(11) NOT NULL,
  `poliklinik_id` int(11) NOT NULL,
  `oda_no` varchar(20) NOT NULL,
  `yatak_no` varchar(20) NOT NULL,
  `durum` enum('Boş','Dolu','Temizlikte','Bakımda') DEFAULT 'Boş'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yatis_islemleri`
--

CREATE TABLE `yatis_islemleri` (
  `id` int(11) NOT NULL,
  `hasta_id` int(11) NOT NULL,
  `poliklinik_id` int(11) NOT NULL COMMENT 'Klinik bazlı listeleme için',
  `sorumlu_doktor_id` int(11) NOT NULL,
  `oda_no` varchar(20) DEFAULT NULL,
  `islem_turu` varchar(50) NOT NULL COMMENT 'Ameliyat, Yoğun Bakım, Servis Yatış',
  `islem_detay` varchar(255) DEFAULT NULL COMMENT 'Örn: Açık Kalp Ameliyatı',
  `giris_tarihi` datetime NOT NULL,
  `cikis_tarihi` datetime DEFAULT NULL,
  `durum` varchar(50) NOT NULL DEFAULT 'Serviste' COMMENT 'Ameliyatta, Serviste, Taburcu, Vefat',
  `gunluk_ucret` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ameliyat_ucreti` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yatis_islemleri`
--

INSERT INTO `yatis_islemleri` (`id`, `hasta_id`, `poliklinik_id`, `sorumlu_doktor_id`, `oda_no`, `islem_turu`, `islem_detay`, `giris_tarihi`, `cikis_tarihi`, `durum`, `gunluk_ucret`, `ameliyat_ucreti`) VALUES
(1, 54, 11, 9, '310-l', 'Ameliyat', 'Sİnir Aldırma Ameliyatı', '2026-06-08 11:32:09', NULL, 'Serviste', '0.00', '0.00'),
(2, 46, 4, 2, '216', 'Ameliyat', 'kolon kanseri', '2026-06-08 16:44:01', NULL, 'Serviste', '0.00', '0.00'),
(3, 55, 4, 2, '105', 'Yoğun Bakım', 'trafik kazası', '2026-06-08 16:54:34', NULL, 'Serviste', '0.00', '0.00'),
(4, 56, 6, 4, '213', 'Ameliyat', 'mide ameliyatı', '2026-06-08 17:26:55', NULL, 'Serviste', '0.00', '0.00');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yetkililer`
--

CREATE TABLE `yetkililer` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `sifre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yetkililer`
--

INSERT INTO `yetkililer` (`id`, `ad_soyad`, `kullanici_adi`, `sifre`) VALUES
(1, 'Müdür Bey', 'admin', '123456');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `doktorlar`
--
ALTER TABLE `doktorlar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personel_id` (`personel_id`),
  ADD UNIQUE KEY `diploma_no` (`diploma_no`),
  ADD KEY `poliklinik_id` (`poliklinik_id`);

--
-- Tablo için indeksler `faturalar`
--
ALTER TABLE `faturalar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasta_id` (`hasta_id`);

--
-- Tablo için indeksler `hastalar`
--
ALTER TABLE `hastalar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tc_kimlik` (`tc_kimlik`);

--
-- Tablo için indeksler `hemsireler`
--
ALTER TABLE `hemsireler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personel_id` (`personel_id`),
  ADD KEY `poliklinik_id` (`poliklinik_id`);

--
-- Tablo için indeksler `ik_basvurular`
--
ALTER TABLE `ik_basvurular`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ik_personel`
--
ALTER TABLE `ik_personel`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ilaclar`
--
ALTER TABLE `ilaclar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barkod` (`barkod`);

--
-- Tablo için indeksler `muayeneler`
--
ALTER TABLE `muayeneler`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `randevu_id` (`randevu_id`);

--
-- Tablo için indeksler `personeller`
--
ALTER TABLE `personeller`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tc_kimlik` (`tc_kimlik`),
  ADD UNIQUE KEY `eposta` (`eposta`);

--
-- Tablo için indeksler `poliklinikler`
--
ALTER TABLE `poliklinikler`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bolum_adi` (`bolum_adi`);

--
-- Tablo için indeksler `randevular`
--
ALTER TABLE `randevular`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasta_id` (`hasta_id`),
  ADD KEY `doktor_id` (`doktor_id`);

--
-- Tablo için indeksler `receteler`
--
ALTER TABLE `receteler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasta_id` (`hasta_id`);

--
-- Tablo için indeksler `tahliller`
--
ALTER TABLE `tahliller`
  ADD PRIMARY KEY (`id`),
  ADD KEY `muayene_id` (`muayene_id`);

--
-- Tablo için indeksler `yataklar`
--
ALTER TABLE `yataklar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `poliklinik_id` (`poliklinik_id`);

--
-- Tablo için indeksler `yatis_islemleri`
--
ALTER TABLE `yatis_islemleri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasta_id` (`hasta_id`),
  ADD KEY `poliklinik_id` (`poliklinik_id`),
  ADD KEY `sorumlu_doktor_id` (`sorumlu_doktor_id`);

--
-- Tablo için indeksler `yetkililer`
--
ALTER TABLE `yetkililer`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `doktorlar`
--
ALTER TABLE `doktorlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Tablo için AUTO_INCREMENT değeri `faturalar`
--
ALTER TABLE `faturalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `hastalar`
--
ALTER TABLE `hastalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- Tablo için AUTO_INCREMENT değeri `hemsireler`
--
ALTER TABLE `hemsireler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `ik_basvurular`
--
ALTER TABLE `ik_basvurular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `ik_personel`
--
ALTER TABLE `ik_personel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Tablo için AUTO_INCREMENT değeri `ilaclar`
--
ALTER TABLE `ilaclar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `muayeneler`
--
ALTER TABLE `muayeneler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `personeller`
--
ALTER TABLE `personeller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Tablo için AUTO_INCREMENT değeri `poliklinikler`
--
ALTER TABLE `poliklinikler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Tablo için AUTO_INCREMENT değeri `randevular`
--
ALTER TABLE `randevular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Tablo için AUTO_INCREMENT değeri `receteler`
--
ALTER TABLE `receteler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `tahliller`
--
ALTER TABLE `tahliller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yataklar`
--
ALTER TABLE `yataklar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yatis_islemleri`
--
ALTER TABLE `yatis_islemleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `yetkililer`
--
ALTER TABLE `yetkililer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `doktorlar`
--
ALTER TABLE `doktorlar`
  ADD CONSTRAINT `doktorlar_ibfk_1` FOREIGN KEY (`personel_id`) REFERENCES `personeller` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doktorlar_ibfk_2` FOREIGN KEY (`poliklinik_id`) REFERENCES `poliklinikler` (`id`);

--
-- Tablo kısıtlamaları `faturalar`
--
ALTER TABLE `faturalar`
  ADD CONSTRAINT `faturalar_ibfk_1` FOREIGN KEY (`hasta_id`) REFERENCES `hastalar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `hemsireler`
--
ALTER TABLE `hemsireler`
  ADD CONSTRAINT `hemsireler_ibfk_1` FOREIGN KEY (`personel_id`) REFERENCES `personeller` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `hemsireler_ibfk_2` FOREIGN KEY (`poliklinik_id`) REFERENCES `poliklinikler` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `muayeneler`
--
ALTER TABLE `muayeneler`
  ADD CONSTRAINT `muayeneler_ibfk_1` FOREIGN KEY (`randevu_id`) REFERENCES `randevular` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `randevular`
--
ALTER TABLE `randevular`
  ADD CONSTRAINT `randevular_ibfk_1` FOREIGN KEY (`hasta_id`) REFERENCES `hastalar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `randevular_ibfk_2` FOREIGN KEY (`doktor_id`) REFERENCES `doktorlar` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `receteler`
--
ALTER TABLE `receteler`
  ADD CONSTRAINT `receteler_ibfk_1` FOREIGN KEY (`hasta_id`) REFERENCES `hastalar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `tahliller`
--
ALTER TABLE `tahliller`
  ADD CONSTRAINT `tahliller_ibfk_1` FOREIGN KEY (`muayene_id`) REFERENCES `muayeneler` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `yataklar`
--
ALTER TABLE `yataklar`
  ADD CONSTRAINT `yataklar_ibfk_1` FOREIGN KEY (`poliklinik_id`) REFERENCES `poliklinikler` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `yatis_islemleri`
--
ALTER TABLE `yatis_islemleri`
  ADD CONSTRAINT `yatis_islemleri_ibfk_1` FOREIGN KEY (`hasta_id`) REFERENCES `hastalar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yatis_islemleri_ibfk_2` FOREIGN KEY (`poliklinik_id`) REFERENCES `poliklinikler` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `yatis_islemleri_ibfk_3` FOREIGN KEY (`sorumlu_doktor_id`) REFERENCES `doktorlar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
