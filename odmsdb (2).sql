-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 18, 2023 at 09:06 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `odmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'BSIT-2B', 'admin', 5689784589, 'admin@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2020-01-21 11:48:13');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

CREATE TABLE `tblbooking` (
  `ID` int(10) NOT NULL,
  `BookingID` int(10) DEFAULT NULL,
  `ServiceID` int(10) DEFAULT NULL,
  `Name` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `EventDate` varchar(200) DEFAULT NULL,
  `EventStartingtime` varchar(200) DEFAULT NULL,
  `VenueAddress` mediumtext DEFAULT NULL,
  `AdditionalInformation` mediumtext DEFAULT NULL,
  `BookingDate` timestamp NULL DEFAULT current_timestamp(),
  `Remark` varchar(200) DEFAULT NULL,
  `Status` varchar(200) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`ID`, `BookingID`, `ServiceID`, `Name`, `MobileNumber`, `Email`, `EventDate`, `EventStartingtime`, `VenueAddress`, `AdditionalInformation`, `BookingDate`, `Remark`, `Status`, `UpdationDate`) VALUES
(39, 111265404, 11, 'Mike Philip Ramos', 9129226929, 'mikeramos@gmail.com', '2023-06-01', '12 p.m', 'sadsa', 'sadsa', '2023-05-30 20:38:35', 'ok', 'Approved', '2023-05-30 20:38:56'),
(40, 789326073, 11, 'Jenn Julian G. Ros', 912922692, 'jjulsros@gmail.com', '2023-05-31', '10 a.m', 'Saint Gregory The Great Church, Majayjay Laguna', 'Pacho Plaza', '2023-05-30 20:53:27', 'okay po sir ', 'Approved', '2023-05-30 21:02:30'),
(41, 401181398, 14, 'Jonn Jamelo Ros', 975440212, 'jameloros@gmail.com', '2023-06-22', '9 a.m', 'Santa Cruz Parish', 'near 7/11', '2023-05-30 21:21:23', 'noted po we will contact you for further details', 'Approved', '2023-05-30 21:21:45'),
(42, 422303936, 8, 'john paul bruto', 9129226929, 'johnpaulbruto@gmail.com', '2023-06-07', '10 a.m', 'asdsa', 'adsadas', '2023-05-31 04:44:03', 'xzcxz', 'Approved', '2023-05-31 04:44:44'),
(43, 769810701, 13, 'Riyadh Guese Ros', 9754402129, 'Riyadhros@gmail.com', '2023-09-20', '9 a.m', 'Blk 6, Lot 25, Cth Phase II, San Isidro, Cabuyao', 'tabi ng court', '2023-09-18 14:44:55', 'okay po', 'Approved', '2023-09-18 14:45:26'),
(44, 263609950, 11, 'jameloros', 9129226929, 'asas@gmail.com', '2023-10-04', '8 a.m', 'Blk 6 lot 25', 'Centennial TownHomes Phase II', '2023-10-01 04:24:05', NULL, NULL, NULL),
(45, 422899963, 8, 'John Michael Cajayon', 9129226929, 'cajayonjm@gmail.com', '2023-10-18', '8 a.m', 'Bayan LB', 'Katabi ng kalbo', '2023-10-18 05:46:27', NULL, NULL, NULL),
(46, 802196360, 11, 'Bruto, John paul', 9065439043, 'Johnpaulbruto18@gmail.com', '2023-10-25', '12 p.m', 'Laguna', 'With shanghai', '2023-10-18 05:48:43', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblservice`
--

CREATE TABLE `tblservice` (
  `ID` int(10) NOT NULL,
  `ServiceName` varchar(200) DEFAULT NULL,
  `SerDes` varchar(250) NOT NULL,
  `ServicePrice` varchar(200) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblservice`
--

INSERT INTO `tblservice` (`ID`, `ServiceName`, `SerDes`, `ServicePrice`, `CreationDate`) VALUES
(8, 'Wedding Package 1', '2 Professional Videographer, 1 Professional Photographer, 1 Assistant, 20 Pages Magnetic Leather Album, Unlimited Photo, 1 Copy of All USB Type, 1 8x10 Picture Frame, Pre-Nup Pictorial, Highlights Video, Full Cover Video', '19, 500', '2023-05-05 15:05:14'),
(11, 'Wedding Package 2', '3 Professional Videographer, 1 Professional Photographer, 1 Assistant, 30 Pages Magnetic Leather Album, Unlimited Photo, 1 Copy of All USB Type, One 8x10 Picture Frame, One 12x18 Picture Frame, 10 Pages Guest Book, Pre-Nup Pictorial, Same Day Edit', '27,500', '2023-05-05 15:11:32'),
(13, 'Debut Package 1', '2 Professional Videographer, 1 Professional Photographer, 1 Assistant, 20 Page Magnetic Leather Album, Unlimited Photo, One 8x10 Picture Frame, Pre-Debut Pictorial, Highlights Video, Full Cover Video.', '19,500', '2023-05-30 00:29:40'),
(14, 'Debut Package 2', '3 Professional Videographer, 1Professional Photographer, 30 Page Magnetic Leather Album, Unlimited Photo, 1, Assistant, 1 Copy Of All Files Usb Types, One 8x10 Picture Frame, One 12x18 Picture Frame, 10 Page Guest Book, Pre-Debut Pictorial, Same Day ', '27,500', '2023-05-30 00:39:53');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `ID` int(10) NOT NULL,
  `Name` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  `MsgDate` timestamp NULL DEFAULT current_timestamp(),
  `IsRead` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`ID`, `Name`, `MobileNumber`, `Email`, `Message`, `MsgDate`, `IsRead`) VALUES
(10, 'Mike Philip Ramos', 9654402178, 'mikeramos@gmail.com', 'ano tapos naba system nyo?', '2023-05-26 00:39:29', 1),
(11, 'Jenn Julian G. Ros', 9129226929, 'jjulsros@gmail.com', 'pakimessage po ako kung confirmed na po ba yung booking thank you!', '2023-05-28 13:09:03', 1),
(12, 'Jonn Jamelo Ros', 9054402129, 'jameloros@gmail.com', 'GL GL!', '2023-05-28 14:27:10', NULL),
(13, 'Lester Almadovar', 9754402129, 'almadovarlester@gmail.com', 'ano po update sa booking namin - lester', '2023-05-30 02:11:31', NULL),
(14, 'sads', 0, 'asdasd', 'sadsadas', '2023-10-01 03:51:00', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblbooking`
--
ALTER TABLE `tblbooking`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ServiceID` (`ServiceID`);

--
-- Indexes for table `tblservice`
--
ALTER TABLE `tblservice`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID` (`ID`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblbooking`
--
ALTER TABLE `tblbooking`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `tblservice`
--
ALTER TABLE `tblservice`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
