-- Active: 1762973756757@@localhost@3306@salary

--
-- Table structure for `Salary Aggregator` database
--

CREATE TABLE IF NOT EXISTS `company` (
  `CompanyID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `CompanyName` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `job` (
  `JobID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `JobName` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `job_title` (
  `JobTitleID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `JobID` int(11) unsigned NOT NULL,
  `JobTitle` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `website` (
  `WebsiteID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `JobTitleID` int(11) unsigned NOT NULL,
  `CompanyID` int(11) unsigned NOT NULL,
  `WebsiteName` varchar(128) NOT NULL,
  `Salary` int(11) unsigned NOT NULL,
  `Url` text NOT NULL,
  `DateStamp` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `company_job` (
  `CompanyJobID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `CompanyID` int(11) unsigned NOT NULL,
  `JobID` int(11) unsigned NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE INDEX job_comp ON website (JobTitleID, CompanyID);
CREATE INDEX comp_job ON company_job (CompanyID, JobID);
CREATE INDEX job ON job_title (JobID);

INSERT INTO `company` (`CompanyName`) VALUES
('Google'),
('Uber'),
('CareMount Medical');

INSERT INTO `job` (`JobName`) VALUES
('Software Engineer'),
('Software Tester'),
('Driver'),
('Dermatologist'),
('Orthopedic Surgeon');

INSERT INTO `job_title` (`JobID`, `JobTitle`) VALUES
(1, 'Software Engineer Salary'),
(2, 'Software Tester Salary'),
(3, 'Driver Salary'),
(4, 'Dermatologist Salary'),
(5, 'Orthopedic Surgeon Salary');

INSERT INTO `company_job` (`CompanyID`, `JobID`) VALUES
(1, 1),
(1, 2),
(2, 3),
(3, 4),
(3, 5);

INSERT INTO `website` (`JobTitleID`, `CompanyID`, `WebsiteName`, `Salary`, `Url`, `DateStamp`) VALUES
(1, 1, 'Glassdoor', 126732, 'https://www.glassdoor.com/Salary/Google-Software-Engineer-Salaries-E9079_D_KO7,24.htm', '2017-11-04'),
(1, 1, 'Indeed', 127319, 'https://www.indeed.com/salaries/Software-Engineer-Salaries-at-Google', '2017-11-04'),
(1, 1, 'Paysa', 149000, 'https://www.paysa.com/salaries/google--software-engineer', '2017-11-04'),
(1, 1, 'Payscale', 111925, 'https://www.payscale.com/research/US/Job=Software_Engineer/Salary/2931c35d/Google-Inc.', '2017-11-04'),
(3, 2, 'Glassdoor', 126000, 'https://www.glassdoor.com/Salary/Google-Software-Engineer-Salaries-E9079_D_KO7,24.htm', '2017-11-05'),
(3, 2, 'Indeed', 127000, 'https://www.indeed.com/salaries/Software-Engineer-Salaries-at-Google', '2017-11-05'),
(3, 2, 'Paysa', 149000, 'https://www.paysa.com/salaries/google--software-engineer', '2017-11-05'),
(3, 2, 'Payscale', 111000, 'https://www.payscale.com/research/US/Job=Software_Engineer/Salary/2931c35d/Google-Inc.', '2017-11-05'),
(4, 3, 'Glassdoor', 9876, 'https://www.glassdoor.com/Salary/Google-Software-Engineer-Salaries-E9079_D_KO7,24.htm', '2017-11-06'),
(4, 3, 'Indeed', 9765, 'https://www.indeed.com/salaries/Software-Engineer-Salaries-at-Google', '2017-11-06'),
(4, 3, 'Paysa', 8765, 'https://www.paysa.com/salaries/google--software-engineer', '2017-11-06'),
(4, 3, 'Payscale', 8654, 'https://www.payscale.com/research/US/Job=Software_Engineer/Salary/2931c35d/Google-Inc.', '2017-11-06'),
(5, 3, 'Glassdoor', 126111, 'https://www.glassdoor.com/Salary/Google-Software-Engineer-Salaries-E9079_D_KO7,24.htm', '2017-11-07'),
(5, 3, 'Indeed', 127112, 'https://www.indeed.com/salaries/Software-Engineer-Salaries-at-Google', '2017-11-07'),
(5, 3, 'Paysa', 149113, 'https://www.paysa.com/salaries/google--software-engineer', '2017-11-08'),
(5, 3, 'Payscale', 111114, 'https://www.payscale.com/research/US/Job=Software_Engineer/Salary/2931c35d/Google-Inc.', '2017-11-09');