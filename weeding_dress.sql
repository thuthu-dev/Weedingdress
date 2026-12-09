-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 08:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `weeding dress`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `booking_ref` varchar(30) NOT NULL,
  `client_name` varchar(120) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `fitting_date` date NOT NULL,
  `time_slot` varchar(80) NOT NULL,
  `venue_choice` varchar(100) NOT NULL,
  `lighting_choice` varchar(100) NOT NULL,
  `selected_items` text NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `membership_fee` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `booking_ref`, `client_name`, `phone`, `email`, `fitting_date`, `time_slot`, `venue_choice`, `lighting_choice`, `selected_items`, `notes`, `created_at`, `status`, `membership_fee`) VALUES
(3, NULL, 'AUR-D0A943', 'Rosi Ga Ga', '09-750044800', 'gagarosi758@gmail.com', '2026-11-05', '10:30 AM — Morning Bridal Suite', 'Beach & Coastal', 'Daytime / Sunset', 'Periwinkle Blue Embroidered Myanmar Bridal Outfit (M), Ivory and Gold Myanmar Traditional Bridal Outfit (M)', 'tt', '2026-11-24 10:33:09', 'confirmed', 0.00),
(4, NULL, 'AUR-34F20C', 'Thu\'\'', '09-789015000', 'gagarosi758@gmail.com', '2026-11-10', '02:00 PM — Afternoon Champagne Session', 'Beach & Coastal', 'Daytime / Sunset', 'Gold Embroidered Cream Myanmar Bridal Outfit with Cape (M), Pastel Pink Sparkle Bridal Gown with Sheer Cape (M)', 'tt', '2026-11-24 14:14:12', 'confirmed', 0.00),
(5, NULL, 'AUR-A95BC8', 'Yu\'\'', '09-87794038', 'thuthu@81', '2026-11-30', '10:30 AM — Morning Bridal Suite', 'Beach & Coastal', 'Daytime / Sunset', 'Gold Embroidered Cream Myanmar Bridal Outfit with Cape (M), Ivory and Gold Myanmar Traditional Bridal Outfit (M)', 'yy', '2026-11-24 14:15:31', 'confirmed', 0.00),
(6, NULL, 'AUR-05BA81', 'Thu\"', '09-750044800', 'gagarosi758@gmail.com', '2026-11-30', '10:30 AM — Morning Bridal Suite', 'Buddhist Monastery', 'Daytime / Sunset', 'White Sweetheart Beaded Bridal Outfit with Ruffled Sleeves (M) [-20% Member], Pure White Quilted Taikpon & Silver Embroidered Silk Paso Set\r\n\r\n (40R) [-20% Member], Sweet Soft Glam Bridal Makeup & Pearl Hairpiece (Standard Package) [-20% Member], Classic Sharp Groom Makeup & Hair Styling (Standard Package) [-20% Member], Iridescent White Rose & Baby\'s Breath Bridal Bouquet (Standard Package) [-20% Member], Crystal Floral Cluster Necklace, Bracelet & Earrings Set (Standard Package) [-20% Member], Crystal-Trimmed Pointed-Toe Block-Heel Bridal Shoes (Standard Package) [-20% Member]', 'tt', '2026-11-30 03:08:15', 'confirmed', 15000.00),
(8, 5, 'AUR-548BD2', 'Linnbert', '09-750044800', 'gagarosi758@gmail.com', '2026-12-15', '05:30 PM — Evening Candlelight Viewing', 'Grand Ballroom', 'Evening / Candlelit Night', 'Periwinkle Blue Embroidered Myanmar Bridal Outfit (M) [-20% Member], Pure White Quilted Taikpon & Silver Embroidered Silk Paso Set\r\n\r\n (40R) [-20% Member], Soft Glam Bridal Makeup & Veil Styling (Standard Package) [-20% Member], Cascading White & Pink Rose Bridal Bouquet (Standard Package) [-20% Member], Classic Sharp Groom Makeup & Hair Styling (Standard Package) [-20% Member], Ivory and Gold Myanmar Traditional Bridal Outfit (M) [-20% Member]', 'tt', '2026-12-02 03:13:04', 'confirmed', 0.00),
(9, 5, 'AUR-6FC369', 'Linn', '09-750044800', 'gagarosi758@gmail.com', '2026-12-30', '05:30 PM — Evening Candlelight Viewing', 'Buddhist Monastery', 'Evening / Candlelit Night', 'Ivory and Gold Myanmar Traditional Bridal Outfit (M) [-20% Member], Classic Bridal Makeup & Floral Crystal Jewelry Set (Standard Package) [-20% Member]', 'tt', '2026-12-02 03:14:52', 'pending', 0.00),
(10, 6, 'AUR-8B3D59', 'Jujuthu', '09-750044800', 'gagarosi758@gmail.com', '2026-12-31', '05:30 PM — Evening Candlelight Viewing', 'Beach & Coastal', 'Evening / Candlelit Night', 'Pure White Off-Shoulder Draped Floral Mermaid Gown (M) [-20% Member], Emerald Green Velvet Shawl Lapel Tuxedo Set (40R) [-20% Member], Soft Glam Bridal Makeup & Veil Styling (Standard Package) [-20% Member], Editorial Soft Glow Groom Makeup & Hair Styling (Standard Package) [-20% Member], Iridescent White Rose & Baby\'s Breath Bridal Bouquet (Standard Package) [-20% Member], Royal Blue Teardrop Crystal & Pearl Necklace and Earrings Set (Standard Package) [-20% Member], Ivory Satin Bow & Pearl Drop Pointed-Toe Bridal Heels (Standard Package) [-20% Member]', 'tt', '2026-12-02 08:48:03', 'confirmed', 15000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(15) NOT NULL,
  `category` varchar(50) NOT NULL,
  `sub_category` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `fabric_desc` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stock` int(11) NOT NULL DEFAULT 10,
  `is_bestseller` tinyint(1) NOT NULL DEFAULT 0,
  `discount_percent` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category`, `sub_category`, `title`, `fabric_desc`, `price`, `image_url`, `created_at`, `stock`, `is_bestseller`, `discount_percent`) VALUES
(7, 'gown', 'MYANMAR TRADITIONAL', 'Periwinkle Blue Embroidered Myanmar Bridal Outfit', 'Periwinkle blue sweetheart-neckline blouse with sheer sleeves, intricate silver-beaded htamein, and a heavily embroidered lace shawl with pearl drapes.', 250.00, 'https://i.postimg.cc/DwLNXNjf/download-(2).jpg', '2026-11-23 05:00:03', 8, 0, 0),
(8, 'gown', 'MYANMAR TRADITIONAL', 'Ivory and Gold Myanmar Traditional Bridal Outfit', 'Ivory sweetheart corset blouse with gold trim, gold-patterned silk htamein with satin flare hem, and a sheer gold-accented cape train.', 35.10, 'https://i.postimg.cc/Gh42QMjZ/photo-2026-11-24-15-58-00.jpg', '2026-11-24 09:37:26', 7, 0, 0),
(9, 'gown', 'MYANMAR TRADITIONAL', 'Pure White Off-Shoulder Modern Myanmar Bridal Gown', 'Pure white off-shoulder sweetheart bodice with sheer tulle long sleeves, crystal cuff accents, and a silver-embroidered white silk htamein.', 320.00, 'https://i.postimg.cc/wvf9tT2y/photo-2026-11-24-19-04-46.jpg', '2026-11-24 12:40:18', 10, 0, 0),
(10, 'gown', 'MYANMAR TRADITIONAL', 'White Sweetheart Beaded Bridal Outfit with Ruffled Sleeves', 'White sheer beaded sweetheart corset bodice with structured boning, delicate sequin details, and ruffled tulle arm accents.', 340.00, 'https://i.postimg.cc/VvX1KB1H/photo-2026-11-24-19-07-56.jpg', '2026-11-24 12:40:18', 9, 0, 0),
(11, 'gown', 'MYANMAR TRADITIONAL', 'Pastel Pink Sparkle Bridal Gown with Sheer Cape', 'Pastel pink sequined/beaded fitted gown with a deep keyhole neckline, beaded waist trim, sheer sleeves, and a flowing pink tulle cape.', 330.00, 'https://i.postimg.cc/50RjhmZk/photo-2026-11-24-19-15-44.jpg', '2026-11-24 12:49:58', 9, 0, 0),
(12, 'gown', 'MYANMAR TRADITIONAL', 'Lilac Embroidered Myanmar Traditional Bridal Outfit   ', 'Lilac embroidered blouse with sheer sleeves and peplum detail, silver-beaded htamein, and a matching patterned shawl.', 350.00, 'https://i.postimg.cc/qM0g9gYp/photo-2026-11-24-19-18-34.jpg', '2026-11-24 12:49:58', 10, 0, 0),
(13, 'gown', 'MYANMAR TRADITIONAL', 'Golden Yellow Beaded Myanmar Traditional Bridal Outfit', 'Golden yellow embroidered blouse with sheer beaded sleeves, ornate gold and silver beaded htamein, and a sheer yellow shawl with embroidered border.', 360.00, 'https://i.postimg.cc/bNJfDh2h/photo-2026-11-24-19-20-28.jpg', '2026-11-24 12:53:03', 10, 0, 0),
(14, 'gown', 'MYANMAR TRADITIONAL', 'Champagne Beaded Bridal Outfit with White Ruffled Sleeves', 'Champagne beaded illusion-neck bodice with matching beaded htamein and voluminous white ruffled tulle sleeves with floral accents.', 370.00, 'https://i.postimg.cc/zXM6yRrR/photo-2026-11-24-19-22-01.jpg', '2026-11-24 12:53:03', 10, 0, 0),
(15, 'gown', 'MYANMAR TRADITIONAL', 'Gold Embroidered Cream Myanmar Bridal Outfit with Cape', 'Cream strapless corset bodice with gold embroidery and sequins, matching gold-patterned htamein, and an ornate gold-embroidered sheer cape.', 390.00, 'https://i.postimg.cc/V68dm66B/photo-2026-11-24-19-30-43.jpg', '2026-11-24 13:02:23', 0, 1, 5),
(18, 'gown', 'Ball Gown', 'Ivory Satin Strapless Ball Gown with Crystal Waist', 'Ivory satin strapless bodice with a V-shaped crystal-beaded waistline, full gathered ball gown skirt, and sheer bridal veil.', 420.00, 'https://i.postimg.cc/mgLTB5Qb/photo-2026-11-24-20-46-59.jpg', '2026-11-24 14:21:58', 10, 5, 0),
(19, 'gown', 'Ball Gown', 'White Strapless Embroidered Ball Gown with Veil', 'White strapless structured bodice and voluminous pleated skirt with silver floral embroidery and beadwork, paired with a sheer bridal veil.', 370.00, 'https://i.postimg.cc/q7tV7VqW/photo-2026-11-24-20-50-44.jpg', '2026-11-24 14:21:58', 10, 0, 0),
(20, 'gown', 'Ball Gown', 'White Off-Shoulder Lace Beaded Ball Gown with Veil', 'White off-shoulder sweetheart bodice with 3D floral lace and sparkle beadwork, full embellished ball gown skirt, and sheer bridal veil.', 480.00, 'https://i.postimg.cc/YCKmRMKD/photo-2026-11-24-20-53-32.jpg', '2026-11-24 14:28:50', 10, 0, 0),
(21, 'gown', 'Ball Gown', 'Ivory Off-Shoulder Crystal Beaded Ball Gown with Veil', 'Ivory off-shoulder sweetheart bodice with sparkling crystal and bead embroidery, voluminous satin ball gown skirt with ornate front beading, and sheer bridal veil.', 490.00, 'https://i.postimg.cc/RFHWKDpS/photo-2026-11-24-20-56-16.jpg', '2026-11-24 14:28:50', 10, 0, 0),
(22, 'gown', 'Ball Gown', 'Ice Blue & White Lace Puff-Sleeve Ball Gown', 'Ice blue and white high-neck illusion bodice with intricate lace and beading, voluminous sheer puff sleeves with beaded cuffs, and a full embroidered tulle ball gown skirt.', 500.00, 'https://i.postimg.cc/j5s1JpSw/photo-2026-11-24-20-59-38.jpg', '2026-11-24 14:32:36', 10, 0, 0),
(23, 'gown', 'Ball Gown', 'Pure White High-Neck Off-Shoulder Lace Ball Gown', 'Pure white high-neck illusion and off-shoulder bodice with intricate lace and pearl fringe details, voluminous embroidered tulle ball gown skirt, and back bow accent.', 520.00, 'https://i.postimg.cc/3N0Fy1mW/photo-2026-11-24-21-00-42.jpg', '2026-11-24 14:32:36', 10, 0, 0),
(24, 'gown', 'A-Line', 'Ivory Strapless Bow Sparkle Tulle A-Line Gown', 'Ivory strapless structured bodice with a delicate sheer tulle bow accent on the bust and a flowing sparkly tulle A-line skirt.', 430.00, 'https://i.postimg.cc/C5kS4pHs/photo-2026-11-25-09-07-55.jpg', '2026-11-25 02:44:12', 10, 0, 0),
(25, 'gown', 'A-Line', 'Pure White Asymmetric Draped Organza A-Line Gown', 'Pure white strapless bodice with asymmetric structured pleating, flowing sheer organza A-line skirt, and a bow-accented bridal veil.', 440.00, 'https://i.postimg.cc/m2SGZwdn/photo-2026-11-25-09-12-30.jpg', '2026-11-25 02:44:12', 10, 0, 0),
(26, 'gown', 'A-Line', 'Pure White Off-Shoulder Ruffled Organza A-Line Gown', 'Pure white off-shoulder draped bodice with pleated ruffle neckline, short flutter sleeves, and a full flowing sheer organza A-line skirt.', 460.00, 'https://i.postimg.cc/zfbMhSj5/photo-2026-11-25-09-14-49.jpg', '2026-11-25 02:48:03', 10, 0, 0),
(27, 'gown', 'A-Line', 'Pure White Draped A-Line Gown with Pearl Sleeves', 'Pure white strapless draped bodice with a flowing A-line skirt, paired with sheer pearl-dotted long sleeves and pearl neck accent.', 470.00, 'https://i.postimg.cc/NFSp7LkC/photo-2026-11-25-09-32-53.jpg', '2026-11-25 02:48:03', 10, 0, 0),
(28, 'gown', 'A-Line', 'Pure White Strapless 3D Floral A-Line Gown', 'Pure white strapless structured bodice with a flowing A-line skirt scattered with delicate 3D floral appliqués and beadwork.', 465.00, 'https://i.postimg.cc/dQH2MPFd/photo-2026-11-25-09-18-40.jpg', '2026-11-25 02:51:14', 10, 0, 0),
(29, 'gown', 'A-Line', 'Pure White Pleated Strapless A-Line Gown with Side Bow', 'Pure white strapless bodice with structured fan pleats, flowing A-line skirt, and an oversized side waist bow accent.', 475.00, 'https://i.postimg.cc/jjx2d2Qq/photo-2026-11-25-09-20-26.jpg', '2026-11-25 02:51:14', 10, 0, 0),
(34, 'gown', 'A-Line', 'Pure White Strapless Draped Organza A-Line Gown', 'Pure white strapless bodice with asymmetric pleated draping, a sculptural waist bow/cascade accent, and a flowing sheer organza A-line skirt with horsehair hem.', 455.00, 'https://i.postimg.cc/dV1VT1S4/photo-2026-11-25-09-26-35.jpg', '2026-11-25 02:58:51', 10, 0, 0),
(36, 'gown', 'A-Line', 'Pure White Strapless Sheath Gown with Detachable Organza Overskirt', 'Pure white strapless fitted column gown paired with a detachable sheer organza overskirt that creates a flowing A-line silhouette and train.', 480.00, 'https://i.postimg.cc/3NNDrBpj/photo-2026-11-25-09-47-04.jpg', '2026-11-25 03:23:59', 10, 0, 0),
(37, 'gown', 'A-Line', 'Pure White Strapless Diagonal Beaded Satin A-Line Gown', 'Pure white strapless structured bodice with diagonal beaded/crystal trim lines, a flowing smooth satin A-line skirt with subtle beading along the seam, and a back bow accent.', 460.00, 'https://i.postimg.cc/1RVqdWmR/photo-2026-11-25-09-55-13.jpg', '2026-11-25 03:27:24', 10, 0, 0),
(38, 'gown', 'MERMAID', 'Pure White Off-Shoulder Draped Floral Mermaid Gown', 'Pure white off-shoulder sweetheart bodice with soft gathered draping, a 3D floral shoulder detail, and a sleek fitted crepe/satin mermaid skirt with a subtle sweep train.', 430.00, 'https://i.postimg.cc/y6GTggdN/photo-2026-11-25-09-59-30.jpg', '2026-11-25 03:33:35', 9, 1, 0),
(39, 'gown', 'MERMAID', 'Pure White Off-Shoulder Draped Satin Gown with Organza Back Bow', 'Pure white off-shoulder cowl-draped bodice with a structured corset waist, asymmetric wrapped satin skirt, and an oversized sheer organza back bow train.', 470.00, 'https://i.postimg.cc/267SpBKW/photo-2026-11-25-10-04-56.jpg', '2026-11-25 03:43:14', 10, 1, 0),
(40, 'gown', 'MERMAID', 'Pure White Off-Shoulder Puff Sleeve Jacquard Mermaid Gown', 'Pure white strapless sweetheart-notch bodice with detachable off-shoulder puff sleeves and a sculpted floral-jacquard mermaid skirt with a sweep train.', 450.00, 'https://i.postimg.cc/B6LRHWxj/photo-2026-11-25-10-14-00.jpg', '2026-11-25 03:48:26', 10, 0, 0),
(41, 'gown', 'MERMAID', 'Ivory Strapless Sequined Lace Sheath Column Gown', 'Ivory strapless corset bodice with sheer side boning detail, all-over shimmering sequined floral lace overlay, and a sleek floor-length column/sheath skirt.', 465.00, 'https://i.postimg.cc/SNDVST9x/photo-2026-11-25-10-19-10.jpg', '2026-11-25 03:50:57', 10, 0, 0),
(43, 'suit', 'MYANMAR TRADITIONAL', 'Sky Blue Embroidered Silk Taikpon & Acheik Paso Set', 'Sky blue lustrous silk Taikpon jacket featuring subtle tonal chest embroidery and a floral brooch accent, paired with a traditional checkered Acheik/Luntaya silk Paso and matching sky blue Gaung Baung.', 360.00, 'https://i.postimg.cc/qM9dkscK/Wedding-myanmar-man-shirt.jpg', '2026-11-29 23:02:42', 10, 0, 0),
(45, 'suit', 'MYANMAR TRADITIONAL', 'Pure White Quilted Taikpon & Silver Embroidered Silk Paso Set\r\n\r\n', 'Pure white textured diamond-quilted Taikpon jacket with a mandarin collar, paired with a white silk Paso featuring intricate silver floral embroidery and a matching white Gaung Baung.', 380.00, 'https://i.postimg.cc/VsVxRqh5/Beautiful-beginning-filled-with-love-elegance-and-happiness.jpg', '2026-11-29 23:13:25', 7, 0, 0),
(48, 'suit', 'MYANMAR TRADITIONAL', 'Soft Grey Silk Taikpon & Blue-Bronze Acheik Paso Set', 'Soft grey silk Taikpon jacket with a crisp white inner collar and gold feather brooch accent, paired with a blue and bronze checkered Acheik silk Paso and a white Gaung Baung.', 370.00, 'https://i.postimg.cc/cJVSJQG9/download-(3).jpg', '2026-11-29 23:17:34', 10, 0, 0),
(49, 'suit', 'MYANMAR TRADITIONAL', 'Champagne Gold Embroidered Ceremonial Coat & Paso Set', 'Champagne gold and blush silk ceremonial outer coat with intricate gold floral embroidery, ruby-toned bead accents, and mandarin collar inner jacket, paired with a matching gold-patterned silk Paso and Gaung Baung.', 490.00, 'https://i.postimg.cc/RFKzJNMM/Hein-Wai-Yan-wedding-outfit.jpg', '2026-11-29 23:18:20', 10, 0, 0),
(50, 'suit', 'tuxedo', 'Black Satin Peak Lapel Tuxedo & Cummerbund Set', 'Classic black tailored tuxedo with satin peak lapels, pleated white formal shirt with dark studs, patterned black satin cummerbund, and matching black bow tie.', 450.00, 'https://i.postimg.cc/7L41rRfj/Men-s-Black-Tailcoat-Tuxedo-Elegant-Formal-Wear-Classic-Gentleman-Style.jpg', '2026-11-29 23:23:46', 10, 0, 0),
(51, 'suit', 'tuxedo', 'Ivory White Dinner Jacket & Black Tuxedo Set', 'Tailored ivory white dinner jacket with peak lapels and white floral boutonniere, paired with a black waistcoat, pleated white shirt with dark studs, black bow tie, and black tuxedo trousers.', 440.00, 'https://i.postimg.cc/5tmB4mzg/20-White-Dinner-Jacket-Wedding-Ideas-for-a-Polished-Groom-Look.jpg', '2026-11-29 23:25:04', 10, 0, 0),
(52, 'suit', 'tuxedo', 'Ivory Dinner Jacket & Black Cummerbund Tuxedo Set', 'Tailored ivory dinner jacket with a white floral boutonniere, paired with a pleated white dress shirt with dark studs, black cummerbund, black bow tie, and black tuxedo trousers.', 435.00, 'https://i.postimg.cc/52Bvgmnr/20-White-Dinner-Jacket-Wedding-Ideas-for-a.jpg', '2026-11-29 23:26:57', 10, 0, 0),
(53, 'suit', 'linen', 'Sand Beige Tailored Coastal Linen Suit', 'Lightweight breathable sand beige linen suit jacket with notch lapels, matching tailored trousers, and a crisp white linen-cotton shirt for outdoor and beach weddings.', 340.00, 'https://i.postimg.cc/nc8G1MnJ/download-(4).jpg', '2026-11-29 23:32:12', 10, 0, 0),
(54, 'suit', 'linen', 'All-Black Monochrome Formal Groom Suit', 'Sleek tailored all-black two-button formal suit jacket with notch lapels and white pocket square, paired with a matching black dress shirt, black necktie, and white rose boutonniere.', 395.00, 'https://i.postimg.cc/WbM6Yj4w/download-(5).jpg', '2026-11-29 23:33:12', 10, 0, 0),
(55, 'suit', 'linen', 'Dove Grey Garden & Coastal Linen Blend Suit', 'Lightweight dove grey tailored linen-blend suit jacket with notch lapels and cream rose boutonniere, paired with a crisp light shirt, textured grey necktie, and matching trousers.', 355.00, 'https://i.postimg.cc/SxkLw5XZ/download-(6).jpg', '2026-11-29 23:33:49', 10, 0, 0),
(56, 'suit', 'velvet', 'Burgundy Velvet Tuxedo Jacket & Cream Trousers Set', 'Rich burgundy velvet dinner jacket with black satin peak lapels and white pocket square, paired with a crisp white dress shirt, black bow tie, and tailored cream wide-leg trousers.', 460.00, 'https://i.postimg.cc/Gp0RLFCV/Korean-Men-s-Formal-Dinner-Outfit-Burgundy-Velvet-Tuxedo-Cream-Wide-Leg-Trousers.jpg', '2026-11-29 23:42:21', 10, 0, 0),
(57, 'suit', 'velvet', 'Emerald Green Velvet Shawl Lapel Tuxedo Set', 'Luxurious emerald green velvet dinner jacket with a sleek black satin shawl lapel and white pocket square, paired with a pleated white tuxedo shirt with black studs, black bow tie, and tailored black trousers.', 465.00, 'https://i.postimg.cc/HLGmYwmn/Luxury-Green-Velvet-Dinner-Jacket-for-Men-s-Wedding-Style.jpg', '2026-11-29 23:42:56', 9, 0, 0),
(58, 'suit', 'velvet', 'Black Velvet Double-Breasted Satin Lapel Tuxedo', 'Luxurious black velvet double-breasted tuxedo jacket featuring wide black satin peak lapels and an ornate floral brooch, paired with a black dress shirt, matching black bow tie, and tailored black trousers.', 480.00, 'https://i.postimg.cc/wBhp71xL/Black-Velvet-Double-Breasted-Tuxedo-Blazer-for-Men-Luxury-Satin-Lapel-Wedding-Jacket.jpg', '2026-11-29 23:43:24', 10, 0, 0),
(59, 'beauty', 'makeup', 'Soft Glam Bridal Makeup & Veil Styling', 'Luminous soft glam bridal makeup featuring radiant dewy skin, soft peach-rose blush and glossy nude lips, defined lashes, sleek center-parted updo, and a delicate sheer bridal veil.', 180.00, 'https://i.postimg.cc/Vvy0X73S/deanmua.jpg', '2026-11-30 01:34:55', 7, 0, 0),
(60, 'beauty', 'makeup', 'Classic Bridal Makeup & Floral Crystal Jewelry Set', 'Refined bridal makeup with a subtle winged liner, soft rosy blush, and glossy lips, paired with a floral crystal and pearl choker necklace, matching floral stud earrings, and a sheer tulle veil.', 210.00, 'https://i.postimg.cc/8kW6TS6W/𝑘𝑤𝑎𝑘𝑖𝑒.jpg', '2026-11-30 01:35:21', 9, 0, 0),
(61, 'beauty', 'makeup', 'Sweet Soft Glam Bridal Makeup & Pearl Hairpiece', 'Soft bridal makeup featuring rosy cheeks, defined lashes, and glossy coral-rose lips, styled with side-swept bangs and a pearl-and-crystal headband.', 185.00, 'https://i.postimg.cc/XNQ0GZF1/download-(8).jpg', '2026-11-30 01:36:34', 9, 0, 0),
(62, 'beauty', 'makeup', 'Natural Clean Groom Makeup & Hair Styling', 'Fresh, natural groom makeup featuring smooth even-toned skin, softly groomed eyebrows, natural lip tint, and sleek styled hair paired with an ivory tailored suit jacket and white shirt.', 150.00, 'https://i.postimg.cc/W1m8zZq6/download-(10).jpg', '2026-11-30 01:41:53', 10, 0, 0),
(63, 'beauty', 'makeup', 'Classic Sharp Groom Makeup & Hair Styling', 'Refined, natural groom makeup with smooth glowing skin, neatly shaped brows, and subtle lip conditioning, paired with a classic side-parted hairstyle, black tailored suit, white shirt, black tie, and crisp pocket square.', 160.00, 'https://i.postimg.cc/z3ZwXDJK/download-(11).jpg', '2026-11-30 01:41:53', 7, 0, 0),
(64, 'beauty', 'makeup', 'Editorial Soft Glow Groom Makeup & Hair Styling', 'Editorial groom makeup with luminous, natural skin, defined brows, and soft lip tone, paired with textured layered hair, a tailored black suit jacket with satin lapels, crisp white dress shirt, and black necktie.', 170.00, 'https://i.postimg.cc/9FdgRKvX/Zhang-Ling-He.jpg', '2026-11-30 01:44:34', 9, 0, 0),
(65, 'beauty', 'accessories', 'Pearl Cluster Hair Comb & Pearl-Trimmed Bridal Veil', 'Delicate sheer tulle bridal veil accented with scattered pearls and a beaded pearl edge, secured with a luminous cluster pearl hair comb on a sleek low updo.', 145.00, 'https://i.postimg.cc/nc2YtJym/𝘭𝘦𝘦𝘯𝘢-𝘴𝘢𝘬𝘶𝘳𝘢.jpg', '2026-11-30 01:48:55', 10, 0, 0),
(66, 'beauty', 'accessories', '2-Tier Pearl Bridal Veil with Crystal Enamel Flower Comb', 'Two-tier sheer tulle bridal veil scattered with luminous pearls and paired with a delicate crystal and enamel floral hair comb over a classic low bun.', 165.00, 'https://i.postimg.cc/Bvr2CQKy/2-TIER-PEARL-BRIDAL-VEIL-WITH-CRYSTAL-ENAMEL-FLOWER-COMB-Wedding-Veils.jpg', '2026-11-30 01:48:55', 10, 0, 0),
(67, 'beauty', 'accessories', 'Satin Bowknot Double-Layered Rolled-Edge Bridal Veil Clip', 'Double-layered sheer white tulle bridal veil hair clip with delicate rolled edges, topped with a clean white satin bowknot and flowing ribbon tails.', 120.00, 'https://i.postimg.cc/vH2gzZRq/1pc-White-Double-layered-Veil-shaped-Hair-Clip-With-Rolled-Edge-Bowknot-Ribbon-Design-For-Weddin.jpg', '2026-11-30 01:51:04', 10, 0, 0),
(68, 'beauty', 'accessories', 'Iridescent White Rose & Baby\'s Breath Bridal Bouquet', 'Romantic bridal bouquet crafted with white roses featuring delicate iridescent petal edges, surrounded by airy white baby\'s breath and natural green stems.', 140.00, 'https://i.postimg.cc/c19LqkD1/50-26-13-2-pieces-Bouquet-de-roses-blanches-artificielles-roses-en-soie-holographiques-irisees-avec.jpg', '2026-11-30 01:57:12', 8, 0, 0),
(69, 'beauty', 'accessories', 'Romantic White & Blush Rose Bridal Bouquet', 'Soft romantic bridal bouquet arranged with classic white roses, delicate blush rosebuds, airy baby\'s breath, lush green foliage, and a neat white satin stem wrap.', 145.00, 'https://i.postimg.cc/qRQMv148/Romantic-White-Blush-Bridal-Bouquet-Soft-Luxury-Wedding-Flowers.jpg', '2026-11-30 01:57:12', 10, 0, 0),
(70, 'beauty', 'accessories', 'Cascading White & Pink Rose Bridal Bouquet', 'Lush cascading bridal bouquet arranged with white and soft pink roses, delicate white star-like blossoms, eucalyptus and trailing greenery, flowing ivory ribbons, and pearl-tipped pins.', 165.00, 'https://i.postimg.cc/nh8ZZyqF/Best-Flowers-for-Your-Wedding-Bouquet.jpg', '2026-11-30 01:57:12', 8, 0, 0),
(71, 'beauty', 'accessories', 'Teardrop Crystal Leaf Choker & Drop Earrings Set', 'Bridal jewelry set featuring a marquise-cut crystal leaf choker necklace with a sparkling teardrop pendant and matching teardrop drop earrings.', 155.00, 'https://i.postimg.cc/Px79yD4j/Teardrop-Diamond-Choker-Set-Bridal-Party-Wear.jpg', '2026-11-30 02:00:59', 10, 0, 0),
(72, 'beauty', 'accessories', 'Crystal Floral Cluster Necklace, Bracelet & Earrings Set', 'Coordinated bridal jewelry set featuring a sparkling crystal floral cluster necklace, matching bracelet, and drop cluster earrings in a silver-tone setting.', 175.00, 'https://i.postimg.cc/Bt9y9Gky/Wedding-Jewelry-Set.jpg', '2026-11-30 02:00:59', 9, 0, 0),
(73, 'beauty', 'accessories', 'Royal Blue Teardrop Crystal & Pearl Necklace and Earrings Set', 'Elegant bridal jewelry set featuring a pearl and crystal leaf necklace with a royal blue teardrop halo pendant, paired with matching royal blue teardrop drop earrings.', 170.00, 'https://i.postimg.cc/pTgxT43w/Royal-Blue-Sapphire-Teardrop-Necklace-Earrings-Elegant-Crystal-Jewelry-Set.jpg', '2026-11-30 02:00:59', 9, 0, 0),
(74, 'beauty', 'accessories', 'Lace & Beaded Pointed-Toe Ankle-Strap Bridal Shoes', 'Elegant white bridal footwear featuring delicate lace detailing, beaded pearl and crystal accents across a pointed V-throat vamp, cushioned insole, and a slim ankle strap.', 150.00, 'https://i.postimg.cc/fbcPDqYh/beautiful-white-footwear.jpg', '2026-11-30 02:30:56', 10, 0, 0),
(75, 'beauty', 'accessories', 'Crystal-Trimmed Pointed-Toe Block-Heel Bridal Shoes', 'White bridal block-heel shoes accented with sparkling crystal floral clusters along the V-throat vamp and matching crystal-embellished ankle strap.', 160.00, 'https://i.postimg.cc/QCtYgXPR/White-Leather-Wedding-Shoes-Petal-Perfection-EU-36-US-5-5-cm-1-96-in-(Block)-White.jpg', '2026-11-30 02:30:56', 9, 0, 0),
(76, 'beauty', 'accessories', 'Ivory Satin Bow & Pearl Drop Pointed-Toe Bridal Heels', 'Ivory satin pointed-toe bridal high heels featuring a sheer organza back bow, dangling crystal floral and pearl drop charm, side cutout detailing, and metallic heel tips.', 155.00, 'https://i.postimg.cc/KckHYYPk/Elegant-Ivory-Bow-Heels-for-Women-Luxury-Pearl-Detail-High-Heels.jpg', '2026-11-30 02:32:46', 9, 0, 0),
(77, 'beauty', 'accessories', 'Ivory Rose & Gold Leaf Lapel Pin with Pearl Stick Pin', 'Elegant groom suit lapel pin featuring a sculpted ivory rose, metallic gold leaf accents, and a matching pearl-topped stick pin for formal wedding attire.', 45.00, 'https://i.postimg.cc/0QJ09bTd/Men-s-Polyester-Rose-Lapel-Pin-Multiple-Colors-Elegant-Wedding-Party-Accessory-with-Pearl-Detail.jpg', '2026-11-30 02:35:56', 10, 0, 0),
(78, 'beauty', 'accessories', 'Ivory Rose & White Berry Groom Floral Boutonniere', 'Groom suit boutonniere crafted with ivory roses, white berries, delicate accent blossoms, and lush green foliage for a classic wedding look.', 40.00, 'https://i.postimg.cc/g013tGxb/Boutonniere-de-pochette-rose-ivoire-Fleur-du-marie.jpg', '2026-11-30 02:35:57', 10, 0, 0),
(79, 'beauty', 'accessories', 'Crimson & Black Jacquard Bowtie, Pocket Square, Cufflinks & Floral Brooch Set', 'Formal groom accessory set featuring a crimson and black paisley jacquard silk-blend bow tie, matching pocket square, coordinating cufflinks, and a burgundy floral lapel pin.', 65.00, 'https://i.postimg.cc/4xScnXb5/Hi-Tie-Silk-Men-s-Bowtie-Pocket-Square-Cufflinks-Brooch-Set-Jacquard-Butterfly-Knot-Bow-Tie-for-Male.jpg', '2026-11-30 02:35:57', 10, 0, 0),
(80, 'beauty', 'accessories', 'Gold & Black Dial Mesh-Strap Groom Dress Watch', 'Sleek groom watch featuring a gold-tone round case, minimalist black dial with XII and VI Roman numeral markers and gold hands, and a textured black strap.', 135.00, 'https://i.postimg.cc/VNXN1wKp/download-(13).jpg', '2026-11-30 02:38:24', 10, 0, 0),
(81, 'beauty', 'accessories', 'Square Black Dial & Brown Strap Quartz Groom Watch', 'Modern groom watch featuring a rounded square dark-tone case, minimalist black dial with white hour markers, silver-tone hands, and a warm brown strap.', 125.00, 'https://i.postimg.cc/5yK4p2t5/download-(14).jpg', '2026-11-30 02:38:24', 10, 0, 0),
(82, 'beauty', 'accessories', 'Black Patent Leather Lace-Up Groom Dress Shoes', 'Glossy black patent leather lace-up dress shoes for the groom, accented with a bold red interior lining, small crystal stud details, and a low stacked heel.', 175.00, 'https://i.postimg.cc/YCmPzTQN/download-(12).jpg', '2026-11-30 02:41:22', 10, 0, 0),
(83, 'beauty', 'accessories', 'Black Leather Lace-Up Groom Dress Shoes with Watch & Bowtie', 'Sleek black leather lace-up formal dress shoes for the groom, styled with a silver-tone rectangular dress watch and a classic black bow tie.', 175.00, 'https://i.postimg.cc/hGsHV3vZ/Make-a-subtle-and-stylish-statement-in-our-Bourke-lace-up.jpg', '2026-11-30 02:41:22', 10, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_member` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password_hash`, `role`, `created_at`, `is_member`) VALUES
(1, 'admin_ThuThu', 'admin_ThuThu', NULL, '$2y$10$uzOtgk2DWQvGSHdo4Phub.4Prpj18dRlXIAJ26xOkq1u5I3vMOUCK', 'admin', '2026-11-29 04:50:01', 0),
(2, 'Nway', 'Nway', NULL, '$2y$10$uQ8JH./Py7q16QNhgzoN4.Re9eOC4kuqPFM4FKiMn09zvAUxHe2VS', 'customer', '2026-11-29 23:59:48', 1),
(3, 'admin_Rii', 'admin_Rii', NULL, '$2y$10$EhLAXjlgPzOPph42H3tbz.lPTXQjSi8tmg29l22wnOUaACrEz5YZS', 'admin', '2026-11-30 02:47:28', 0),
(4, 'Yuri', 'Yuri', NULL, '$2y$10$WD5PS/ukJLvbZaMPsE7rNOwKKI413iWnQ04.PgD5GhfR2sIOMFdw2', 'customer', '2026-11-30 03:00:43', 1),
(5, 'Linn', 'Linn', NULL, '$2y$10$hC/6dAGa2sVWIrqXppQV1ux/SrgFAysJhb4mp9DhAksY31xcB6i96', 'customer', '2026-12-02 02:47:16', 1),
(6, 'Juju', '1234', NULL, '$2y$10$mTL..U.i4nYits8ccn9zXujdby21kKzxt9QvusDoUWIZdb/UgJWXG', 'customer', '2026-12-02 08:39:54', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_ref` (`booking_ref`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
