-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 08:32 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `govicare`
--

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `id` int(11) NOT NULL,
  `crop` varchar(50) NOT NULL,
  `disease_name` varchar(150) NOT NULL,
  `display_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `symptoms` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `prevention` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`id`, `crop`, `disease_name`, `display_name`, `description`, `symptoms`, `treatment`, `prevention`, `created_at`) VALUES
(1, 'Corn', 'Cercospora_leaf_spot Gray_leaf_spot', 'Cercospora Leaf Spot / Gray Leaf Spot', 'A fungal disease caused by Cercospora species. It affects corn leaves and is favored by warm, humid conditions and prolonged leaf wetness.', 'Small brown or tan spots initially appear on lower leaves. These develop into long, rectangular gray or tan lesions with parallel edges restricted by leaf veins. Severe infections can cause leaves to dry and die.', 'Use corn hybrids with resistance or tolerance to the disease. Reduce infected crop residues where practical and consider crop rotation. Fungicides may be considered when disease pressure is high, following locally approved product labels.', 'Avoid continuous corn cultivation where disease pressure is high. Rotate with non-host crops, manage infected crop residues, select resistant hybrids and monitor lower leaves regularly.', '2026-12-02 01:50:49'),
(2, 'Corn', 'Common_rust', 'Common Rust', 'A fungal disease caused by Puccinia sorghi. It mainly affects corn leaves and produces rust-colored spore pustules.', 'Small yellowish flecks develop into raised, elongated orange, reddish-brown or brick-red pustules. Pustules may appear on both upper and lower leaf surfaces. Severe infection can cause premature leaf drying.', 'Select resistant or tolerant corn hybrids. Monitor disease development and seek local agricultural advice if infection is severe. Use only locally registered fungicides according to their labels.', 'Grow resistant hybrids, monitor crops regularly, maintain good crop health and manage volunteer corn plants where appropriate.', '2026-12-02 01:50:49'),
(3, 'Corn', 'Northern_Leaf_Blight', 'Northern Leaf Blight', 'A fungal disease caused by Exserohilum turcicum. It causes leaf blight in corn and is favored by moderate temperatures and extended periods of leaf wetness.', 'Long, elliptical or cigar-shaped grayish-green to tan lesions develop on leaves. Lesions often begin on lower leaves and spread upward. Severe infection can cause large areas of leaf tissue to die.', 'Use resistant or tolerant hybrids. Manage infected crop residues and consider crop rotation. Fungicide use may be considered when disease risk is high and should follow local recommendations and approved labels.', 'Plant resistant hybrids, rotate corn with non-host crops, manage infected crop debris, avoid prolonged leaf wetness where practical and regularly inspect lower leaves.', '2026-12-02 01:50:49'),
(4, 'Corn', 'healthy', 'Healthy Corn Leaf', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No clear disease symptoms are identified by the model. The leaf may have normal green coloration and healthy-looking tissue.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', '2026-12-02 01:50:49'),
(5, 'Tomato', 'Bacterial_spot', 'Bacterial Spot', 'A bacterial disease caused by Xanthomonas species. It affects tomato leaves, stems and fruits.', 'Small water-soaked spots develop on leaves and may become dark brown or black with yellow halos. Severe infections can cause leaf yellowing and defoliation. Raised scabby spots may appear on fruits.', 'Remove severely infected plant material where practical. Copper-based products may provide limited protection when locally approved, but cannot cure infected tissue. Seek local agricultural advice.', 'Use certified disease-free seeds and healthy transplants. Avoid overhead irrigation, reduce leaf wetness, sanitize tools and rotate crops with non-host plants.', '2026-12-02 01:50:49'),
(6, 'Tomato', 'Early_blight', 'Early Blight', 'A fungal disease caused by Alternaria solani. It commonly affects older tomato leaves and can also affect stems and fruits.', 'Brown spots with characteristic concentric rings develop on older leaves, often surrounded by yellowing. Spots may enlarge and cause leaves to die. Dark lesions may also occur on stems and fruits.', 'Remove heavily infected leaves and manage crop debris. Maintain good plant nutrition. Approved fungicides may help protect healthy tissue when used according to local recommendations.', 'Rotate crops, use healthy transplants, avoid prolonged leaf wetness, maintain suitable plant spacing and remove infected plant debris.', '2026-12-02 01:50:49'),
(7, 'Tomato', 'Late_blight', 'Late Blight', 'A destructive disease caused by the oomycete Phytophthora infestans. It can spread rapidly under cool, humid and wet conditions.', 'Irregular water-soaked pale green or brown lesions develop on leaves and rapidly turn brown. White fungal-like growth may appear on the underside of leaves in humid conditions. Brown firm lesions may develop on fruits.', 'Remove infected plant parts where practical and seek immediate local agricultural advice. Use only locally approved late blight products according to label directions. Severely affected plants may need removal.', 'Use healthy planting material, avoid overhead irrigation, improve air circulation, monitor crops during wet weather and remove infected crop debris.', '2026-12-02 01:50:49'),
(8, 'Tomato', 'Leaf_Mold', 'Leaf Mold', 'A fungal disease caused by Passalora fulva, also known as Fulvia fulva. It mainly affects tomato leaves under humid conditions.', 'Pale green or yellow patches appear on the upper leaf surface. Olive-green to brown velvety fungal growth develops on the corresponding lower leaf surface. Severe infection causes leaf curling and drying.', 'Remove heavily affected leaves carefully and improve ventilation. Where necessary, use locally approved fungicides according to agricultural recommendations and product labels.', 'Maintain good air circulation, avoid excessive humidity and leaf wetness, use healthy seedlings, clean crop residues and choose resistant varieties where available.', '2026-12-02 01:50:49'),
(9, 'Tomato', 'Septoria_leaf_spot', 'Septoria Leaf Spot', 'A fungal disease caused by Septoria lycopersici. It mainly affects tomato leaves and commonly begins on older foliage.', 'Numerous small circular spots develop on leaves. Spots have gray or tan centers with dark margins and may contain tiny black fruiting bodies. Severely affected leaves turn yellow and fall.', 'Remove infected lower leaves and crop debris. Avoid working among wet plants. Fungicides may be considered when necessary, following local approval and label instructions.', 'Rotate crops, remove infected plant residues, use healthy seedlings, avoid overhead watering and maintain adequate spacing.', '2026-12-02 01:50:49'),
(10, 'Tomato', 'Spider_mites Two-spotted_spider_mite', 'Spider Mites / Two-Spotted Spider Mite', 'A feeding injury caused by spider mites, commonly Tetranychus urticae. These tiny pests feed on tomato leaf cells.', 'Fine pale stippling appears on leaves, followed by yellowing, bronzing and drying. Fine webbing may be visible on the undersides of leaves and around growing points during heavy infestations.', 'Inspect leaf undersides and confirm mite presence. Remove heavily infested leaves where practical. Use suitable locally approved miticides or other integrated pest management measures according to expert advice.', 'Monitor plants regularly, conserve natural mite predators, manage weeds and avoid unnecessary broad-spectrum insecticide applications that can destroy beneficial organisms.', '2026-12-02 01:50:49'),
(11, 'Tomato', 'Target_Spot', 'Target Spot', 'A fungal disease caused by Corynespora cassiicola. It can affect tomato leaves, stems and fruits.', 'Brown circular spots develop on leaves and often show concentric target-like rings. Lesions can enlarge, merge and cause leaf yellowing and premature defoliation.', 'Remove severely infected plant material and manage crop residues. Use locally approved fungicides only when recommended and follow product label instructions.', 'Use healthy planting material, rotate crops with suitable non-host plants, maintain good air circulation and avoid prolonged leaf wetness.', '2026-12-02 01:50:49'),
(12, 'Tomato', 'Tomato_Yellow_Leaf_Curl_Virus', 'Tomato Yellow Leaf Curl Virus', 'A viral disease caused by Tomato yellow leaf curl virus and transmitted mainly by whiteflies.', 'Young leaves become small, yellow and curled upward. Plants may become stunted and show shortened internodes. Flower production and fruit set can be greatly reduced.', 'There is no curative treatment for virus-infected plants. Remove severely infected plants where appropriate and manage whitefly populations using integrated pest management.', 'Use healthy seedlings, resistant varieties where available, monitor and manage whiteflies, remove infected plants and control weed hosts around fields.', '2026-12-02 01:50:49'),
(13, 'Tomato', 'Tomato_mosaic_virus', 'Tomato Mosaic Virus', 'A viral disease caused by Tomato mosaic virus. It can spread through infected seeds, contaminated hands, tools and plant debris.', 'Leaves may show light and dark green mosaic patterns, distortion and narrowing. Plants may become stunted and fruits can develop uneven coloration or reduced quality.', 'There is no curative treatment for infected plants. Remove infected plants where appropriate and avoid handling healthy plants after touching infected plants without cleaning hands and tools.', 'Use certified virus-free seeds, resistant varieties where available, sanitize tools and hands, remove infected plant debris and avoid tobacco contamination when handling plants.', '2026-12-02 01:50:49'),
(14, 'Tomato', 'healthy', 'Healthy Tomato Leaf', 'The tomato leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No clear disease symptoms are identified by the model. The leaf may show normal green coloration and healthy-looking tissue.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds and seedlings, maintain field hygiene, provide balanced nutrients and water, and inspect plants regularly.', '2026-12-02 01:50:49'),
(15, 'Brinjal', 'Bacterial_Blight', 'Bacterial Blight', 'A bacterial disease affecting brinjal plants and causing blight symptoms on leaves and other plant parts.', 'Water-soaked spots may develop on leaves and become brown or black. Infected areas may enlarge, causing leaf blighting and drying. Symptoms can vary with environmental conditions.', 'Remove severely affected plant parts where practical. There is no reliable cure for heavily infected plants. Seek local agricultural advice before using any plant protection product.', 'Use healthy planting material, remove infected crop debris, maintain field hygiene, avoid working among wet plants and rotate with suitable non-host crops.', '2026-12-02 01:50:49'),
(16, 'Brinjal', 'Bacterial_Leaf_Spot', 'Bacterial Leaf Spot', 'A bacterial disease that causes leaf spots on brinjal plants.', 'Small water-soaked spots develop on leaves and may become brown or dark with yellow margins. Spots can enlarge and merge, causing leaf yellowing and premature leaf fall.', 'Remove severely infected leaves and plant debris. Use healthy planting material and seek local agricultural recommendations for disease management.', 'Use disease-free seeds and seedlings, sanitize tools, avoid overhead irrigation, maintain field hygiene and rotate crops with non-host plants.', '2026-12-02 01:50:49'),
(17, 'Brinjal', 'Bacterial_Wilt', 'Bacterial Wilt', 'A soil-borne bacterial disease caused by the Ralstonia solanacearum species complex. It causes vascular wilt in brinjal.', 'Plants may suddenly wilt while leaves remain green initially. Brown discoloration can appear inside the stem vascular tissue. A bacterial ooze test may help distinguish bacterial wilt.', 'There is no reliable curative treatment for infected plants. Remove and safely dispose of infected plants where appropriate. Avoid moving contaminated soil and water.', 'Use healthy seedlings, maintain field sanitation, improve drainage, avoid contaminated irrigation water and rotate with suitable non-host crops.', '2026-12-02 01:50:49'),
(18, 'Brinjal', 'Cercospora_Leaf_Spot', 'Cercospora Leaf Spot', 'A fungal leaf spot disease associated with Cercospora species that affects brinjal foliage.', 'Small circular or irregular brown spots appear on leaves. Lesions may enlarge, develop grayish centers and cause yellowing or premature leaf drying.', 'Remove heavily infected leaves and crop debris. Maintain plant health and seek local advice if disease becomes severe. Use only approved fungicides according to label directions.', 'Use healthy seedlings, improve air circulation, avoid prolonged leaf wetness, remove infected debris and practice crop rotation.', '2026-12-02 01:50:49'),
(19, 'Brinjal', 'Healthy', 'Healthy Brinjal Leaf', 'The brinjal leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No clear disease symptoms are identified by the model. The leaf may show normal green coloration and healthy-looking tissue.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds and seedlings, maintain field hygiene, provide balanced nutrients and water, and inspect plants regularly.', '2026-12-02 01:50:49'),
(20, 'Brinjal', 'Little_Leaf', 'Little Leaf', 'Little leaf is a serious phytoplasma-associated disease of brinjal, commonly transmitted by leafhoppers.', 'Leaves become unusually small, narrow and crowded. Internodes become shortened, giving plants a bushy appearance. Flowers may become green and malformed, and fruit production can be greatly reduced.', 'There is no reliable curative treatment for infected plants. Remove severely affected plants where appropriate and manage the insect vectors using integrated pest management.', 'Use healthy seedlings, remove infected plants and weed hosts, monitor leafhoppers and use locally recommended vector management practices.', '2026-12-02 01:50:49'),
(21, 'Brinjal', 'Mosaic_Virus', 'Mosaic Virus', 'A viral disease that causes mosaic symptoms and leaf deformation in brinjal plants.', 'Leaves may show alternating light and dark green patches, mottling, distortion and reduced leaf size. Plant growth and fruit production may be reduced.', 'There is no curative treatment for virus-infected plants. Remove severely infected plants where appropriate and manage insect vectors according to local recommendations.', 'Use healthy planting material, remove infected plants and weed hosts, monitor insect vectors and maintain field sanitation.', '2026-12-02 01:50:49'),
(22, 'Brinjal', 'Powdery_Mildew', 'Powdery Mildew', 'A fungal disease that produces powdery fungal growth on brinjal leaves and can reduce plant vigor.', 'White or grayish powder-like patches appear on leaf surfaces. Infected leaves may turn yellow, become dry and fall prematurely.', 'Remove severely affected leaves where practical. Improve air circulation and seek local agricultural advice about approved fungicides if necessary.', 'Maintain suitable plant spacing, monitor plants regularly, remove infected plant debris and avoid excessive nitrogen fertilization.', '2026-12-02 01:50:49');

-- --------------------------------------------------------

--
-- Table structure for table `scans`
--

CREATE TABLE `scans` (
  `id` int(11) NOT NULL,
  `disease_name` varchar(100) DEFAULT NULL,
  `confidence` int(11) DEFAULT NULL,
  `crop` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `prevention` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scans`
--

INSERT INTO `scans` (`id`, `disease_name`, `confidence`, `crop`, `description`, `treatment`, `prevention`, `image_path`, `created_at`) VALUES
(1, 'Healthy Corn Leaf', 49, 'Corn', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', 'scan_20261203_174511_8647c4b9decd1b84.png', '2026-12-03 16:45:13'),
(2, 'Healthy Corn Leaf', 49, 'Corn', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', 'scan_20261203_182153_bb179debf1740873.png', '2026-12-03 17:21:54'),
(3, 'Healthy Corn Leaf', 49, 'Corn', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', 'scan_20261203_183426_01d8ec182ed44498.png', '2026-12-03 17:34:27'),
(4, 'Healthy Corn Leaf', 49, 'Corn', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', 'scan_20261203_184111_5e138646758a8e34.png', '2026-12-03 17:41:12'),
(5, 'Healthy Corn Leaf', 49, 'Corn', 'The corn leaf is classified as healthy because the AI model did not identify any of its trained disease classes.', 'No disease-specific treatment is indicated by this prediction. Continue normal crop care, irrigation and balanced nutrient management.', 'Use healthy seeds, maintain proper field hygiene, provide balanced nutrients and water, and inspect plants regularly for early signs of disease.', 'scan_20261203_191942_538864bfc44dd948.png', '2026-12-03 18:19:42'),
(6, 'Early Blight', 77, 'Tomato', 'A fungal disease caused by Alternaria solani. It commonly affects older tomato leaves and can also affect stems and fruits.', 'Remove heavily infected leaves and manage crop debris. Maintain good plant nutrition. Approved fungicides may help protect healthy tissue when used according to local recommendations.', 'Rotate crops, use healthy transplants, avoid prolonged leaf wetness, maintain suitable plant spacing and remove infected plant debris.', 'scan_20261203_193322_ffbbd716745ece70.png', '2026-12-03 18:33:23'),
(7, 'Bacterial Leaf Spot', 67, 'Brinjal', 'A bacterial disease that causes leaf spots on brinjal plants.', 'Remove severely infected leaves and plant debris. Use healthy planting material and seek local agricultural recommendations for disease management.', 'Use disease-free seeds and seedlings, sanitize tools, avoid overhead irrigation, maintain field hygiene and rotate crops with non-host plants.', 'scan_20261203_193542_9574c9ccc44c0c02.png', '2026-12-03 18:35:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_crop_disease` (`crop`,`disease_name`);

--
-- Indexes for table `scans`
--
ALTER TABLE `scans`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `scans`
--
ALTER TABLE `scans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
