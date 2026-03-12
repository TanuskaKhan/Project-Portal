-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 03, 2026 at 05:29 AM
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
-- Database: `project_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `dish`
--

CREATE TABLE `dish` (
  `DishID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CuisineType` varchar(100) DEFAULT NULL,
  `EstCalories` int(11) DEFAULT 0,
  `EstCost` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dish`
--

INSERT INTO `dish` (`DishID`, `Name`, `Description`, `CuisineType`, `EstCalories`, `EstCost`) VALUES
(1, 'Grilled Chicken Salad', 'Healthy salad with grilled chicken breast', 'American', 350, 180),
(2, 'Vegetable Stir Fry', 'Mixed vegetables with soy sauce', 'Asian', 300, 100),
(3, 'Pasta Carbonara', 'Creamy pasta with bacon', 'Italian', 500, 250),
(4, 'Rice and Fish Curry', 'Steamed rice with spicy Rui fish curry', 'Bangladeshi', 450, 150),
(5, 'Bhuna Khichuri', 'Spiced rice and lentils with beef', 'Bangladeshi', 600, 120),
(6, 'Panta Ilish', 'Fermented rice with Hilsa fish', 'Bangladeshi', 550, 400),
(7, 'Vegetable Bhorta', 'Mashed mixed vegetables with mustard oil', 'Bangladeshi', 200, 60);

-- --------------------------------------------------------

--
-- Table structure for table `food_image_analysis`
--

CREATE TABLE `food_image_analysis` (
  `Analysis_ID` int(11) NOT NULL,
  `Image_URL` varchar(255) NOT NULL,
  `Detected_Calories` int(11) DEFAULT NULL,
  `UserID` int(11) NOT NULL,
  `Log_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `goal`
--

CREATE TABLE `goal` (
  `Goal_id` int(11) NOT NULL,
  `Target_Weight` float NOT NULL,
  `Start_Date` date NOT NULL,
  `End_Date` date NOT NULL,
  `UserID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `goal`
--

INSERT INTO `goal` (`Goal_id`, `Target_Weight`, `Start_Date`, `End_Date`, `UserID`) VALUES
(1, 125, '2026-01-02', '2026-01-30', 4),
(2, 50, '2026-01-02', '2026-01-27', 4),
(3, 60, '2026-01-02', '2026-01-30', 4);

-- --------------------------------------------------------

--
-- Table structure for table `ingredient`
--

CREATE TABLE `ingredient` (
  `IngredientID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `UnitOfMeasure` varchar(50) DEFAULT NULL,
  `UnitCost` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredient`
--

INSERT INTO `ingredient` (`IngredientID`, `Name`, `UnitOfMeasure`, `UnitCost`) VALUES
(1, 'Olive Oil', 'Liter', 1200),
(2, 'Mustard Oil', 'Liter', 350),
(3, 'Basmati Rice', 'kg', 150),
(4, 'Miniket Rice', 'kg', 75),
(5, 'Salmon', 'kg', 1800),
(6, 'Rui Fish', 'kg', 450),
(7, 'Broccoli', 'kg', 120),
(8, 'Spinach (Palong Shak)', 'kg', 40),
(9, 'Quinoa', 'kg', 800),
(10, 'Lentils (Mushur Dal)', 'kg', 110);

-- --------------------------------------------------------

--
-- Table structure for table `meal_composition`
--

CREATE TABLE `meal_composition` (
  `DishID` int(11) NOT NULL,
  `IngredientID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meal_log`
--

CREATE TABLE `meal_log` (
  `Log_id` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Meal_type` varchar(50) NOT NULL,
  `Total_calorie` int(11) DEFAULT 0,
  `Total_cost` float DEFAULT 0,
  `UserID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_log`
--

INSERT INTO `meal_log` (`Log_id`, `Date`, `Meal_type`, `Total_calorie`, `Total_cost`, `UserID`) VALUES
(1, '2026-01-03', 'Lunch', 450, 12.5, 2),
(2, '2026-01-02', 'Breakfast', 125, 123, 4),
(3, '2026-01-02', 'Breakfast', 152, 150, 4),
(4, '2026-01-02', 'Lunch', 220, 1200, 4),
(5, '2026-01-05', 'Breakfast', 1200, 150, 4),
(6, '2026-01-04', 'Lunch', 1500, 200, 4);

-- --------------------------------------------------------

--
-- Table structure for table `meal_log_dish`
--

CREATE TABLE `meal_log_dish` (
  `Log_id` int(11) NOT NULL,
  `DishID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `substitution`
--

CREATE TABLE `substitution` (
  `Substitution_ID` int(11) NOT NULL,
  `OriginalIngredientID` int(11) NOT NULL,
  `SubstituteIngredientID` int(11) NOT NULL,
  `CostSaving` float DEFAULT 0,
  `Note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `substitution`
--

INSERT INTO `substitution` (`Substitution_ID`, `OriginalIngredientID`, `SubstituteIngredientID`, `CostSaving`, `Note`) VALUES
(1, 1, 2, 850, 'Locally available and healthier for some cooking'),
(2, 3, 4, 75, 'Standard daily staple'),
(3, 5, 6, 1350, 'Excellent local source of protein'),
(4, 7, 8, 80, 'Rich in iron and vitamins'),
(5, 9, 10, 690, 'High protein local alternative');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Gender` varchar(50) DEFAULT NULL,
  `Age` int(11) DEFAULT 25,
  `Height` float DEFAULT NULL,
  `Weight` float DEFAULT NULL,
  `ActivityLevel` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`UserID`, `Name`, `Email`, `Password`, `Gender`, `Age`, `Height`, `Weight`, `ActivityLevel`) VALUES
(1, 'System Admin', 'admin123@gmail.com', '$2y$10$PyP8J5Q4fvr39owruxd4L.FgtvxxqsmMpBPS1caOmaojmJVHRE2/e', 'Other', 25, 0, 0, 'None'),
(2, 'John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Male', 25, 180, 85, 'Moderate'),
(3, 'Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Female', 25, 165, 60, 'Active'),
(4, 'Nazmus Sakib', 'sakib@gmail.com', '$2y$10$qTXZ/.zSdofu72FlWWMFH.eNyphrk1uHgl8XO3mwu0Log6lCGIWmq', 'Male', 25, 155, 60, 'Sedentary'),
(5, 'adsafd', 'abc@gmail.com', '$2y$10$jp437mZaQWN4wpXr1soDqO1YDV21E53PASJ6Xuo/WGzGjkrhCRXRG', 'Male', 25, 215, 215, 'Sedentary'),
(6, 'Sakib', 'asddff@gmail.com', '$2y$10$y8dZcx.2kayekT4Uu/rjaOWwRFCtZKbUhmwHbYtsDD38BIQiN8jnC', 'Male', 25, 125, 55, 'Sedentary'),
(7, 'karim', 'karim@gmail.com', '$2y$10$I33kfShoGlNkCkJdyXPYOOE7k1QEboXIfVXTKs4tlCqS3a4UHEJaO', 'Male', 30, 150, 55, 'Moderate'),
(8, 'karim', 'karim1@gmail.com', '$2y$10$7bVd0OI4ZIfV6VnA5qqk7udTP0rxhDSmRMzL.KrtJ2JDVn2JYKxHG', 'Male', 30, 155, 55, 'Sedentary'),
(9, 'wsad', 'wsad@gmail.com', '$2y$10$.QnRmSxWA0FSuXynXAx/6OyB2Jn5EZ6p37ZfbOrtYgiC.rsKo/WDe', 'Male', 25, 165, 55, 'Sedentary');

-- --------------------------------------------------------

--
-- Table structure for table `weight_history`
--

CREATE TABLE `weight_history` (
  `HistoryID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Weight` float NOT NULL,
  `Date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weight_history`
--

INSERT INTO `weight_history` (`HistoryID`, `UserID`, `Weight`, `Date`) VALUES
(1, 2, 85, '2026-01-02'),
(2, 3, 60, '2026-01-02'),
(3, 4, 60, '2026-01-02'),
(4, 5, 215, '2026-01-02'),
(5, 6, 55, '2026-01-02');

-- --------------------------------------------------------

--
-- Table structure for table `workout`
--

CREATE TABLE `workout` (
  `WorkoutID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Type` varchar(100) DEFAULT NULL,
  `CalorieBurnRate` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout`
--

INSERT INTO `workout` (`WorkoutID`, `Name`, `Type`, `CalorieBurnRate`) VALUES
(1, 'Running', 'Cardio', 10),
(2, 'Weight Lifting', 'Strength', 6),
(3, 'Yoga', 'Flexibility', 4),
(4, 'Cricket', 'Sports', 5.5),
(5, 'Kabaddi', 'High Intensity', 8),
(7, 'Swimming (Pond)', 'Cardio', 7);

-- --------------------------------------------------------

--
-- Table structure for table `workout_log`
--

CREATE TABLE `workout_log` (
  `Log_ID` int(11) NOT NULL,
  `Date` date NOT NULL,
  `UserID` int(11) NOT NULL,
  `WorkoutID` int(11) NOT NULL,
  `Duration` int(11) DEFAULT 30,
  `CaloriesBurned` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_log`
--

INSERT INTO `workout_log` (`Log_ID`, `Date`, `UserID`, `WorkoutID`, `Duration`, `CaloriesBurned`) VALUES
(1, '2026-01-03', 2, 1, 30, 0),
(2, '2026-01-02', 4, 1, 30, 0),
(3, '2026-01-03', 4, 1, 30, 0),
(4, '2026-01-02', 4, 2, 30, 0),
(5, '2026-01-02', 4, 4, 30, 165),
(6, '2026-01-02', 4, 1, 30, 300),
(7, '2026-01-20', 4, 2, 10, 60),
(8, '2026-01-12', 4, 2, 30, 180),
(9, '2026-01-02', 4, 1, 30, 300),
(10, '2026-01-04', 4, 1, 30, 300),
(11, '2026-01-03', 4, 1, 30, 300),
(12, '2026-01-03', 4, 1, 30, 300);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dish`
--
ALTER TABLE `dish`
  ADD PRIMARY KEY (`DishID`);

--
-- Indexes for table `food_image_analysis`
--
ALTER TABLE `food_image_analysis`
  ADD PRIMARY KEY (`Analysis_ID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `Log_id` (`Log_id`);

--
-- Indexes for table `goal`
--
ALTER TABLE `goal`
  ADD PRIMARY KEY (`Goal_id`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `ingredient`
--
ALTER TABLE `ingredient`
  ADD PRIMARY KEY (`IngredientID`);

--
-- Indexes for table `meal_composition`
--
ALTER TABLE `meal_composition`
  ADD PRIMARY KEY (`DishID`,`IngredientID`),
  ADD KEY `IngredientID` (`IngredientID`);

--
-- Indexes for table `meal_log`
--
ALTER TABLE `meal_log`
  ADD PRIMARY KEY (`Log_id`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `meal_log_dish`
--
ALTER TABLE `meal_log_dish`
  ADD PRIMARY KEY (`Log_id`,`DishID`),
  ADD KEY `DishID` (`DishID`);

--
-- Indexes for table `substitution`
--
ALTER TABLE `substitution`
  ADD PRIMARY KEY (`Substitution_ID`),
  ADD KEY `OriginalIngredientID` (`OriginalIngredientID`),
  ADD KEY `SubstituteIngredientID` (`SubstituteIngredientID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `weight_history`
--
ALTER TABLE `weight_history`
  ADD PRIMARY KEY (`HistoryID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `workout`
--
ALTER TABLE `workout`
  ADD PRIMARY KEY (`WorkoutID`);

--
-- Indexes for table `workout_log`
--
ALTER TABLE `workout_log`
  ADD PRIMARY KEY (`Log_ID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `WorkoutID` (`WorkoutID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dish`
--
ALTER TABLE `dish`
  MODIFY `DishID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `food_image_analysis`
--
ALTER TABLE `food_image_analysis`
  MODIFY `Analysis_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goal`
--
ALTER TABLE `goal`
  MODIFY `Goal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ingredient`
--
ALTER TABLE `ingredient`
  MODIFY `IngredientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `meal_log`
--
ALTER TABLE `meal_log`
  MODIFY `Log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `substitution`
--
ALTER TABLE `substitution`
  MODIFY `Substitution_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `weight_history`
--
ALTER TABLE `weight_history`
  MODIFY `HistoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `workout`
--
ALTER TABLE `workout`
  MODIFY `WorkoutID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `workout_log`
--
ALTER TABLE `workout_log`
  MODIFY `Log_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `food_image_analysis`
--
ALTER TABLE `food_image_analysis`
  ADD CONSTRAINT `food_image_analysis_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_image_analysis_ibfk_2` FOREIGN KEY (`Log_id`) REFERENCES `meal_log` (`Log_id`) ON DELETE CASCADE;

--
-- Constraints for table `goal`
--
ALTER TABLE `goal`
  ADD CONSTRAINT `goal_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `meal_composition`
--
ALTER TABLE `meal_composition`
  ADD CONSTRAINT `meal_composition_ibfk_1` FOREIGN KEY (`DishID`) REFERENCES `dish` (`DishID`) ON DELETE CASCADE,
  ADD CONSTRAINT `meal_composition_ibfk_2` FOREIGN KEY (`IngredientID`) REFERENCES `ingredient` (`IngredientID`) ON DELETE CASCADE;

--
-- Constraints for table `meal_log`
--
ALTER TABLE `meal_log`
  ADD CONSTRAINT `meal_log_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `meal_log_dish`
--
ALTER TABLE `meal_log_dish`
  ADD CONSTRAINT `meal_log_dish_ibfk_1` FOREIGN KEY (`Log_id`) REFERENCES `meal_log` (`Log_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meal_log_dish_ibfk_2` FOREIGN KEY (`DishID`) REFERENCES `dish` (`DishID`) ON DELETE CASCADE;

--
-- Constraints for table `substitution`
--
ALTER TABLE `substitution`
  ADD CONSTRAINT `substitution_ibfk_1` FOREIGN KEY (`OriginalIngredientID`) REFERENCES `ingredient` (`IngredientID`) ON DELETE CASCADE,
  ADD CONSTRAINT `substitution_ibfk_2` FOREIGN KEY (`SubstituteIngredientID`) REFERENCES `ingredient` (`IngredientID`) ON DELETE CASCADE;

--
-- Constraints for table `weight_history`
--
ALTER TABLE `weight_history`
  ADD CONSTRAINT `weight_history_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `workout_log`
--
ALTER TABLE `workout_log`
  ADD CONSTRAINT `workout_log_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `workout_log_ibfk_2` FOREIGN KEY (`WorkoutID`) REFERENCES `workout` (`WorkoutID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
